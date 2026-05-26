@extends('layouts.front')

@section('title', 'Thanh toán — LaptopAZ.vn')

@section('content')
    <h1 class="page-heading checkout-page-title">Thanh toán</h1>

    @if($errors->has('stock'))
        <div class="front-flash front-flash-error">{{ $errors->first('stock') }}</div>
    @endif

    <div class="checkout-grid checkout-grid-compact">
        <div class="checkout-form-card checkout-form-card-compact">
            <h2 class="checkout-subtitle">Thông tin nhận hàng</h2>
            <form method="post" action="{{ route('front.checkout.store') }}" class="checkout-form checkout-form-compact">
                @csrf
                <div class="checkout-row-2">
                    <div>
                        <label class="checkout-label" for="customer_name">Họ tên <span class="req">*</span></label>
                        <input type="text" id="customer_name" name="customer_name" class="checkout-input" required
                               value="{{ old('customer_name', $prefill['name']) }}">
                        @error('customer_name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="checkout-label" for="customer_phone">Số điện thoại <span class="req">*</span></label>
                        <input type="text" id="customer_phone" name="customer_phone" class="checkout-input" required
                               value="{{ old('customer_phone', $prefill['phone']) }}">
                        @error('customer_phone')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div>
                    <label class="checkout-label" for="customer_email">Email</label>
                    <input type="email" id="customer_email" name="customer_email" class="checkout-input"
                           value="{{ old('customer_email', $prefill['email']) }}">
                    @error('customer_email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="checkout-label" for="customer_address">Địa chỉ giao hàng <span class="req">*</span></label>
                    <textarea id="customer_address" name="customer_address" class="checkout-input checkout-textarea-compact" rows="2" required
                              placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành">{{ old('customer_address', $prefill['address']) }}</textarea>
                    @error('customer_address')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <fieldset class="checkout-payment">
                    <legend class="checkout-legend">Phương thức thanh toán</legend>
                    @php $selectedMethod = old('payment_method', $paymentMethods->first()?->code); @endphp
                    @foreach($paymentMethods as $method)
                        <div class="checkout-payment-option" data-payment-option="{{ $method->code }}">
                            <label class="checkout-radio">
                                <input type="radio" name="payment_method" value="{{ $method->code }}" {{ $selectedMethod === $method->code ? 'checked' : '' }} required>
                                <span>{{ $method->name }}</span>
                            </label>
                            @if($method->description)
                                <div class="checkout-payment-desc">{{ $method->description }}</div>
                            @endif
                            @if($method->qr_image_path)
                                <div class="checkout-payment-qr">
                                    <img src="{{ asset('storage/'.$method->qr_image_path) }}" alt="QR {{ $method->name }}">
                                    <button type="button"
                                            class="checkout-qr-zoom-btn"
                                            data-qr-src="{{ asset('storage/'.$method->qr_image_path) }}"
                                            data-qr-alt="QR {{ $method->name }}">
                                        Phóng to QR
                                    </button>
                                </div>
                            @endif
                        </div>
                    @endforeach
                    @error('payment_method')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </fieldset>

                <button type="submit" class="auth-submit checkout-submit-btn">Đặt hàng</button>
            </form>
        </div>

        <div class="checkout-summary-card checkout-summary-compact">
            <h2 class="checkout-subtitle">Đơn hàng ({{ $lines->count() }} sản phẩm)</h2>
            <ul class="checkout-lines">
                @foreach($lines as $line)
                    @php $p = $line['product']; @endphp
                    <li class="checkout-line">
                        <span class="checkout-line-name">{{ $p->name }} × {{ $line['quantity'] }}</span>
                        <span class="checkout-line-price">{{ number_format($line['line_total']) }} đ</span>
                    </li>
                @endforeach
            </ul>
            <p class="checkout-total"><strong>Tổng cộng:</strong> {{ number_format($total) }} đ</p>
            <p class="muted checkout-note">Vui lòng kiểm tra thông tin trước khi đặt hàng.</p>
        </div>
    </div>

    <div class="checkout-qr-modal" id="checkoutQrModal" hidden>
        <div class="checkout-qr-modal-backdrop" data-close-qr-modal></div>
        <div class="checkout-qr-modal-dialog" role="dialog" aria-modal="true" aria-label="QR thanh toán">
            <button type="button" class="checkout-qr-modal-close" data-close-qr-modal aria-label="Đóng">×</button>
            <img id="checkoutQrModalImage" src="" alt="QR thanh toán">
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        (function () {
            const form = document.querySelector('.checkout-form');
            if (!form) return;

            const options = Array.from(form.querySelectorAll('.checkout-payment-option'));
            const radios = Array.from(form.querySelectorAll('input[name="payment_method"]'));
            const zoomButtons = Array.from(form.querySelectorAll('.checkout-qr-zoom-btn'));
            const qrModal = document.getElementById('checkoutQrModal');
            const qrModalImage = document.getElementById('checkoutQrModalImage');
            const closeModalEls = qrModal ? Array.from(qrModal.querySelectorAll('[data-close-qr-modal]')) : [];

            const refreshPaymentOption = () => {
                options.forEach((option) => {
                    const code = option.getAttribute('data-payment-option');
                    const radio = form.querySelector(`input[name="payment_method"][value="${code}"]`);
                    option.classList.toggle('active', !!radio && radio.checked);
                });
            };

            radios.forEach((radio) => {
                radio.addEventListener('change', refreshPaymentOption);
            });

            const openModal = (src, alt) => {
                if (!qrModal || !qrModalImage) return;
                qrModalImage.src = src;
                qrModalImage.alt = alt || 'QR thanh toán';
                qrModal.hidden = false;
                document.body.style.overflow = 'hidden';
            };

            const closeModal = () => {
                if (!qrModal || !qrModalImage) return;
                qrModal.hidden = true;
                qrModalImage.src = '';
                document.body.style.overflow = '';
            };

            zoomButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    openModal(btn.dataset.qrSrc, btn.dataset.qrAlt);
                });
            });

            closeModalEls.forEach((el) => {
                el.addEventListener('click', closeModal);
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && qrModal && !qrModal.hidden) {
                    closeModal();
                }
            });

            refreshPaymentOption();
        })();
    </script>
@endsection
