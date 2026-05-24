<div class="modal fade show" id="ViewTransaction" tabindex="-1" role="dialog" aria-labelledby="transactionModalLabel" aria-modal="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title" id="transactionModalLabel">
                    @lang('global.show') @lang('cruds.transaction.title_singular')
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="card-body">
                    <div class="mb-2 normal_width_table">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th>@lang('cruds.transaction.fields.user')</th>
                                    <td>{{ ucwords($transaction['user']['name']) ?? 'N/A' }}</td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.transaction.fields.plan')</th>
                                    <td>{{ $transaction['subscription']['plan']['name'] ?? 'N/A' }}</td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.transaction.fields.payment_id')</th>
                                    <td>{{ $transaction['payment_id'] ?? 'N/A' }}</td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.transaction.fields.amount')</th>
                                    <td>{{ number_format($transaction['amount'], 2) }} {{ strtoupper($transaction['currency'] ?? '') }}</td>
                                </tr>

                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'paid'    => 'success',
                                        'failed'  => 'danger',
                                    ];
                                @endphp
                                <tr>
                                    <th>@lang('cruds.transaction.fields.payment_status')</th>
                                    <td>
                                        <span class="badge bg-{{ $statusColors[$transaction['payment_status']] ?? 'secondary' }}">
                                            {{ ucfirst($transaction['payment_status'] ?? 'N/A') }}
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.transaction.fields.payment_method')</th>
                                    <td>{{ ucfirst($transaction['payment_method'] ?? 'N/A') }}</td>
                                </tr>

                                @php
                                    $paymentData = $transaction['payment_data'] ?? [];
                                @endphp
                                @if(!empty($paymentData))

                                    <!-- <tr><th>Gateway</th><td>{{ ucfirst($paymentData['gateway'] ?? 'N/A') }}</td></tr>
                                    <tr><th>Card Type</th><td>{{ $paymentData['card_type'] ?? 'N/A' }}</td></tr> -->
                       
                                @endif

                                @php
                                    $userData = $transaction['user_data'] ?? [];
                                @endphp
                                @if(!empty($userData))

                                    <!-- <tr><th>Email</th><td>{{ $userData['email'] ?? 'N/A' }}</td></tr> -->
                                    <!-- <tr><th>Phone</th><td>{{ $userData['country_code'] ?? '' }} {{ $userData['phone'] ?? '' }}</td></tr> -->
                                    <!-- <tr><th>About</th><td>{{ $userData['about'] ?? 'N/A' }}</td></tr> -->

                                    <tr><th>Status</th><td>{{ ucfirst($userData['status'] ?? 'N/A') }}</td></tr>
                                    <!-- <tr><th>Gender</th><td>{{ ucfirst($userData['gender'] ?? 'N/A') }}</td></tr> -->
                                @endif

                                <tr>
                                    <th>@lang('cruds.transaction.fields.created_at')</th>
                                    <td>{{ \Carbon\Carbon::parse($transaction['created_at'])->format(config('constant.date_format.date_time')) ?? 'N/A' }}</td>
                                </tr>

                                <!-- <tr>
                                    <th>@lang('cruds.transaction.fields.updated_at')</th>
                                    <td>{{ \Carbon\Carbon::parse($transaction['updated_at'])->format(config('constant.date_format.date_time')) ?? 'N/A' }}</td>
                                </tr> -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('global.close')</button>
            </div>

        </div>
    </div>
</div>
