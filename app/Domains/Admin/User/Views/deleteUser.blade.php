<div class="delete-page">
    <div class="delete-card" id="deleteCard">

        <!-- LOGO (WILL STAY) -->
        <div class="delete-header">
            <img
                src="{{ getSetting('site_logo') ? getSetting('site_logo') : asset(config('constant.default.logo')) }}"
                alt="Logo"
                class="logo"
            />
        </div>

        <!-- CONTENT (WILL BE REPLACED) -->
        <div id="deleteContent">
            <div class="delete-body">
                <h2 style="text-align:center;color:#0b57a4;">
                    {{ trans('global.user_information', [], $language) }}
                </h2>

                <div class="info-group">
                    <span class="label">{{ trans('global.name', [], $language) }}</span>
                    <span class="value">{{ $user->name }}</span>
                </div>

                <div class="info-group">
                    <span class="label">{{ trans('global.login_email', [], $language) }}</span>
                    <span class="value">{{ $user->email }}</span>
                </div>

                <a href="javascript:void(0)"
                   class="delete-btn"
                   id="deleteAccountBtn"
                   data-url="{{ route('users.delete', $user->uuid) }}">
                    {{ trans('global.delete_account', [], $language) }}
                </a>

            </div>

            <div class="delete-footer">
                © 2026 {{ trans('global.allRightsReserved', [], $language) }}
            </div>
        </div>

    </div>
</div>

<style>
 
    *,
    *::before,
    *::after {
        box-sizing: border-box;
    }
 
    html,
    body {
        margin: 0;
        padding: 0;
        height: 100%;
        overflow: hidden;
    }
 
 
    .delete-page {
        height: 100svh;
        width: 100vw;
 
        display: flex;
        align-items: center;
        justify-content: center;
 
        background: linear-gradient(
            135deg,
            #bfe9f3 0%,
            #eaf7fb 50%,
            #dbeafe 100%
        );
    }
 
    .delete-card {
        width: min(520px, 92vw);
        max-height: 92svh;
 
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        border: 1px solid #e5e7eb;
 
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
 
 
    .delete-header {
        text-align: center;
        padding: 24px 20px 16px;
        flex-shrink: 0;
    }
 
    .delete-header .logo {
        max-width: 120px;
        max-height: 80px;
        margin-bottom: 12px;
    }
 
    .delete-header h2 {
        margin: 0;
        color: #0b57a4;
        font-size: clamp(18px, 2.5vw, 22px);
    }
 
 
    .delete-body {
        padding: 20px 24px;
        flex: 1;
 
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
 
    .info-group {
        margin-bottom: 14px;
    }
 
    .label {
        font-size: 12px;
        color: #6b7280;
    }
 
    .value {
        font-size: 14px;
        font-weight: 600;
        color: #111827;
    }
 
 
    .delete-btn {
        display: block;
        width: 100%;
        margin-top: 20px;
        padding: 12px;
 
        background: #dc2626;
        color: #ffffff;
        text-align: center;
        text-decoration: none;
 
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
    }
 
    .delete-btn:hover {
        background: #b91c1c;
    }
 
 
    .warning {
        margin-top: 10px;
        font-size: 11px;
        text-align: center;
        color: #9ca3af;
    }
 
 
    .delete-footer {
        padding: 12px;
        background: #0b57a4;
        color: #ffffff;
        font-size: 11px;
        text-align: center;
        flex-shrink: 0;
    }
 
    @media (max-width: 768px) {
        .delete-card {
            width: 94vw;
            max-height: 94svh;
        }
    }
 
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const deleteBtn = document.getElementById('deleteAccountBtn');

    if (!deleteBtn) return;

    deleteBtn.addEventListener('click', function () {
        const url = this.dataset.url;

        Swal.fire({
            title: '{{ trans("messages.areYouSure", [], $language) }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: '{{ trans("global.delete_account", [], $language) }}',
            cancelButtonText: '{{ trans("global.cancel", [], $language) ?? "Cancel" }}'
        }).then((result) => {
            if (!result.isConfirmed) return;

            Swal.fire({
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (!data.success) throw new Error(data.message);

                document.getElementById('deleteContent').innerHTML = `
                    <div style="padding:40px 24px;text-align:center;">
                        <h2 style="color:#16a34a;margin-bottom:12px;">
                            {{ trans('messages.crud.delete_record', [], $language) }}
                        </h2>

                       

                        <a href="{{ url('https://juste.ch') }}"
                           style="
                                display:inline-block;
                                padding:12px 24px;
                                background:#0b57a4;
                                color:#ffffff;
                                border-radius:10px;
                                text-decoration:none;
                                font-weight:600;
                           ">
                            {{ trans('global.home', [], $language) ?? 'Home' }}
                        </a>
                    </div>
                `;

                Swal.close();
            })
            .catch(err => {
                Swal.fire({
                    icon: 'error',
                    title: '{{ trans("messages.error_message", [], $language) }}',
                    // text: err.message
                });
            });
        });
    });
});
</script>
