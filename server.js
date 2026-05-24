const express = require('express');

const app = express();

// const https = require('https');
const http = require('http');

const socketIo = require('socket.io');

const mysql = require('mysql');

const fs = require('fs');

const path = require('path');

const FormData = require('form-data');

const axios = require('axios');

const env = require('dotenv').config();



// SSL certificates

// let options = {};

// try {

//     options = {

//         key: fs.readFileSync("./storage/ssl/private.key"),

//         cert: fs.readFileSync("./storage/ssl/certificate.crt"),

//         ca: fs.readFileSync("./storage/ssl/ca_bundle.crt"),

//     };

// } catch (err) {

//     console.error("❌ SSL certificate files missing or invalid:", err.message);

//     process.exit(1);

// }



// MySQL connection (declared but not used)

const connection = mysql.createConnection({ 

    host: process.env.DB_HOST,

    database: process.env.DB_DATABASE,

    user: process.env.DB_USERNAME,

    password: process.env.DB_PASSWORD,

});



// Express over HTTPS

// const server = https.createServer(options, app);
const server = http.createServer(app);



// Socket.IO over HTTPS server

const io = socketIo(server, {

    cors: {

        origin: "*",

        methods: ["GET", "POST"]

    }

});



// Maps

const userSocketMap = {};   // userId => socketIds[]

const typingTimers = {};    // typing key => timeout

const activeChatMap = {};   // userId => chattingWithUserId



// Laravel API URL

const apiUrl = process.env.SOCKET_URL || 'https://juste.ch';



// Middleware for token authentication

io.use(async (socket, next) => {

    const token = socket.handshake.auth.token;



    if (!token) {

        console.log(`[${new Date().toISOString()}] [AUTH] Connection rejected: No token provided`);

        return next(new Error("Authentication error: Token required"));

    }



    try {

        const res = await axios.get(`${apiUrl}/api/user`, {

            headers: { Authorization: `Bearer ${token}` }

        });



        socket.user = res.data?.data;

        socket.LARAVEL_API_TOKEN = token;



        if (!socket.user?.id) {

            return next(new Error("Authentication error: Invalid user data"));

        }



        console.log(`[${new Date().toISOString()}] [AUTH] User authenticated: ${socket.user.id}`);

        next();



    } catch (err) {

        console.log(`[${new Date().toISOString()}] [AUTH] Authentication failed: ${err.response?.data || err.message}`);

        next(new Error("Authentication error: Invalid token"));

    }

});





io.on("connection", (socket) => {

    console.log(`[${new Date().toISOString()}] [CONNECTION] User connected: socketId=${socket.id}, userId=${socket.user?.id || "unknown"}`);

    socket.emit("welcome", "Welcome to the chat");



    // Register user to socket map

    socket.on("register", (userId) => {

        if (!userSocketMap[userId]) userSocketMap[userId] = [];

        if (!userSocketMap[userId].includes(socket.id)) {

            userSocketMap[userId].push(socket.id);

        }

        console.log(`[${new Date().toISOString()}] [REGISTER] User ${userId} registered socket ${socket.id}`);
        io.emit("user_online", { user_id: userId, status: true }); // notify everyone this user is online
    });



    // Online users

    socket.on("get_online_users", () => {
        const onlineUsers = Object.keys(userSocketMap).map(userId => ({
            user_id: userId,
            status: true
        }));
        socket.emit("online_users", onlineUsers);

    });



    // Track active chat

    socket.on("active_chat", async (data) => {

        if (typeof data === "string") {

            try {

                data = JSON.parse(data);

            } catch (err) {

                console.error("Invalid JSON received for active_chat:", data);

                return;

            }

        }

        if (data?.chatting_with) {

            activeChatMap[socket.user.id] = data.chatting_with;

            console.log(`[ACTIVE_CHAT] User ${socket.user.id} chatting with user ${data.chatting_with}`);

        } else {

            delete activeChatMap[socket.user.id];

            console.log(`[ACTIVE_CHAT] User ${socket.user.id} cleared active chat`);

        }

    });



    // Incoming message

    socket.on("message", async (rawMsgData) => {

        console.log(`[${new Date().toISOString()}] [MESSAGE] Incoming message from userId=${socket.user.id}:`, rawMsgData);



        try {

            const msgData = typeof rawMsgData === "string" ? JSON.parse(rawMsgData) : rawMsgData;

            

            const form = new FormData();

            form.append('receiver_id', String(msgData.receiver_id));

            form.append('message', msgData.message || '');

            

            if (msgData.filePath) {

                const absolutePath = path.resolve(msgData.filePath);

                try {

                    await fs.promises.access(absolutePath);

                    form.append('files[]', fs.createReadStream(absolutePath));

                } catch {

                    console.error(`[${new Date().toISOString()}] [ERROR] File not found: ${absolutePath}`);

                    socket.emit("chat_error", "File not found.");

                    return;

                }

            }

            

            // Send message to Laravel API

            const response = await axios.post(`${apiUrl}/api/conversations/send-message`, form, {

                headers: {

                    ...form.getHeaders(),

                    Authorization: `Bearer ${socket.LARAVEL_API_TOKEN}`,

                    Accept: 'application/json',

                }

            });



            const messageData = response.data;

            console.log(`[${new Date().toISOString()}] [MESSAGE] Stored message via Laravel:`, messageData);



            // Notify receiver sockets

            const receiverSockets = userSocketMap[msgData.receiver_id] || [];

            receiverSockets.forEach(receiverSocketId => {

                io.to(receiverSocketId).emit("new_message", messageData);

            });



            // Fetch unread status

            try {

                const unreadRes = await axios.get(`${apiUrl}/api/conversations/has-read`, {

                    headers: {

                        Authorization: `Bearer ${socket.LARAVEL_API_TOKEN}`,

                        Accept: 'application/json',

                    }

                });



                const isUnread = unreadRes.data?.data?.is_unread;



                receiverSockets.forEach(receiverSocketId => {

                    io.to(receiverSocketId).emit("unread_update", {

                        conversation_id: messageData.conversation_id,

                        is_unread: isUnread

                    });

                });

            } catch (err) {

                console.error(`[${new Date().toISOString()}] [ERROR] Failed to fetch unread status:`, err.response?.data || err.message);

            }



            socket.emit("message_sent", messageData);



        } catch (error) {

            console.error(`[${new Date().toISOString()}] [ERROR] Failed to send message:`, error.response?.data || error.message);

            socket.emit("chat_error", "Failed to send message.");

        }

    });



    // Typing events

    socket.on("typing", (data) => {

        if (typeof data === "string") {

            try {

                data = JSON.parse(data);

            } catch {

                console.error("Invalid JSON for typing:", data);

                return;

            }

        }

        const receiverId = data.receiver_id;

        const key = `${receiverId}_${socket.user.id}`;

    

        if (!activeChatMap[socket.user.id]) {

            activeChatMap[socket.user.id] = receiverId;

        }

    

        const receiverSockets = userSocketMap[receiverId] || [];

        receiverSockets.forEach(receiverSocketId => {

            if (String(activeChatMap[socket.user.id]) === String(receiverId)) {

                io.to(receiverSocketId).emit("typing", {

                    sender_id: socket.user.id,

                    is_typing: true

                });

            }

        });

    

        if (typingTimers[key]) clearTimeout(typingTimers[key]);

        typingTimers[key] = setTimeout(() => {

            receiverSockets.forEach(receiverSocketId => {

                if (String(activeChatMap[socket.user.id]) === String(receiverId)) {

                    io.to(receiverSocketId).emit("typing", {

                        sender_id: socket.user.id,

                        is_typing: false

                    });

                }

            });

            delete typingTimers[key];

        }, 3000);

    });



    socket.on("stop_typing", (data) => {

        if (typeof data === "string") {

            try {

                data = JSON.parse(data);

            } catch {

                console.error("Invalid JSON for stop_typing:", data);

                return;

            }

        }

        const receiverId = data.receiver_id;

        const key = `${receiverId}_${socket.user.id}`;

    

        const receiverSockets = userSocketMap[receiverId] || [];

        receiverSockets.forEach(receiverSocketId => {

            if (String(activeChatMap[socket.user.id]) === String(receiverId)) {

                io.to(receiverSocketId).emit("typing", {

                    sender_id: socket.user.id,

                    is_typing: false

                });

            }

        });

    

        if (typingTimers[key]) {

            clearTimeout(typingTimers[key]);

            delete typingTimers[key];

        }

    });



    // Read receipt

    socket.on("message_read", (data) => {

        if (typeof data === "string") {

            try {

                data = JSON.parse(data);

            } catch (err) {

                console.error("Invalid JSON received for message_read:", data);

                return;

            }

        }

        const senderSockets = userSocketMap[data.sender_id] || [];

        senderSockets.forEach(socketId => {

            io.to(socketId).emit("message_read", {

                conversation_id: data.conversation_id,

                reader_id: socket.user.id

            });

        });

    });



    // Disconnect handler

    socket.on("disconnect", () => {

        console.log(`[${new Date().toISOString()}] [DISCONNECT] User disconnected: socketId=${socket.id}, userId=${socket.user?.id || "unknown"}`);



        for (const userId in userSocketMap) {

            const index = userSocketMap[userId].indexOf(socket.id);

            if (index !== -1) {

                userSocketMap[userId].splice(index, 1);

                if (userSocketMap[userId].length === 0) {

                    delete userSocketMap[userId];

                    io.emit("user_online", { user_id: userId, status: false });
                    
                    console.log(`[OFFLINE] User ${userId} went offline`);
                }

                break;

            }

        }

        delete activeChatMap[socket.user?.id];

    });

});



// Start HTTPS server

const port = 5011;

server.listen(port, '127.0.0.1', () => {
    console.log(`Socket running on http://127.0.0.1:${port}`);

    // console.log(`[${new Date().toISOString()}] ✅ HTTPS Socket.IO server running on ${apiUrl}:${port}`);
    // console.log(`[${new Date().toISOString()}] ✅ HTTP Socket.IO server running on ${apiUrl}:${port}`);

});