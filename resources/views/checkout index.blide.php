
@extends('layouts.app')

@section('content')
<style>
    .checkout-page {
        max-width: 1000px;
        margin: 35px auto;
        padding: 20px;
    }

    .checkout-title {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 25px;
    }

    .checkout-card {
        background: white;
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 20px;
    }

    .checkout-card h3 {
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .checkout-field {
        margin-bottom: 15px;
    }

    .checkout-field label {
        display: block;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .checkout-field input,
    .checkout-field textarea,
    .checkout-field select {
        width: 100%;
        padding: 11px;
        border: 1px solid #ddd;
        border-radius: 7px;
        outline: none;
    }

    .checkout-field input:focus,
    .checkout-field textarea:focus,
    .checkout-field select:focus {
        border-color: #e85d8e;
    }

    .checkout-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 13px;
    }

    .checkout-total {
        font-size: 20px;
        font-weight: 700;
        color: #e85d8e;
    }

    .checkout-submit {
        width: 100%;
        border: none;
        padding: 14px;
        background: #e85d8e;
        color: white;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        font-size: 16px;
    }

    .address-option {
        padding: 13px;
        border: 1px solid #eee;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .checkout-error {
        color: #d33;
        font-size: 13px;
        margin-top: 5px;
    }

    @media(max-width: 600px) {
        .checkout-page {
            padding: 12px;
        }
    }
</style>

<div class="checkout-page">
    <h1 class="checkout-title">Checkout Pesanan</h1>

    @if(session('error'))
        <div class="checkout-card" style="color:#d33;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="checkout-card" style="color:#d33;">
            <strong>Periksa kembali data yang kamu masukkan.</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf

        @if($summary['has_physical_items'])
            <div class="checkout-card">
                <h3>Alamat Pengiriman</h3>

                <div class="checkout-field">
                    <label>Pilih metode alamat</label>
                    <select name="address_mode" id="address_mode">
                        <option value="saved" {{ old('address_mode', $addresses->isEmpty() ? 'new' : 'saved') === 'saved' ? 'selected' : '' }}>
                            Gunakan alamat tersimpan
                        </option>
                        <option value="new" {{ old('address_mode') === 'new' || $addresses->isEmpty() ? 'selected' : '' }}>
                            Masukkan alamat baru
                        </option>
                    </select>
                </div>

                <div id="saved_address">
                    @forelse($addresses as $address)
                        <label class="address-option">
                            <input type="radio"
                                   name="address_id"
                                   value="{{ $address->id }}"
                                   style="width:auto;"
                                   {{ old('address_id', $address->is_default ? $address->id : '') == $address->id ? 'checked' : '' }}>

                            <strong>{{ $address->label }}</strong>
                            <br>
                            {{ $address->recipient_name }} - {{ $address->phone }}
                            <br>
                            <small>
                                {{ $address->full_address }},
                                {{ $address->city }},
                                {{ $address->province }}
                                {{ $address->postal_code }}
                            </small>
                        </label>
                    @empty
                        <p>Belum ada alamat tersimpan. Silakan isi alamat baru.</p>
                    @endforelse
                </div>

                <div id="new_address">
                    <div class="checkout-field">
                        <label>Nama Penerima</label>
                        <input type="text" name="recipient_name"
                               value="{{ old('recipient_name', $user->name) }}">
                    </div>

                    <div class="checkout-field">
                        <label>Nomor Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone') }}">
                    </div>

                    <div class="checkout-field">
                        <label>Provinsi</label>
                        <input type="text" name="province" value="{{ old('province') }}">
                    </div>

                    <div class="checkout-field">
                        <label>Kota/Kabupaten</label>
                        <input type="text" name="city" value="{{ old('city') }}">
                    </div>

                    <div class="checkout-field">
                        <label>Kode Pos</label>
                        <input type="text" name="postal_code" value="{{ old('postal_code') }}">
                    </div>

                    <div class="checkout-field">
                        <label>Alamat Lengkap</label>
                        <textarea name="full_address" rows="3">{{ old('full_address') }}</textarea>
                    </div>

                    <div class="checkout-field">
                        <label>
                            <input type="checkbox" name="save_address" value="1" style="width:auto;">
                            Simpan alamat ini untuk pembelian berikutnya
                        </label>
                    </div>

                    <div class="checkout-field">
                        <label>Nama label alamat</label>
                        <input type="text" name="address_label"
                               value="{{ old('address_label', 'Rumah') }}">
                    </div>
                </div>
            </div>
        @endif

        <div class="checkout-card">
            <h3>Metode Pembayaran</h3>

            <div class="checkout-field">
                <label>Pilih Pembayaran</label>
                <select name="payment_method" required>
                    <option value="">-- Pilih Pembayaran --</option>
                    <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>
                        Transfer Bank
                    </option>
                    <option value="e_wallet" {{ old('payment_method') === 'e_wallet' ? 'selected' : '' }}>
                        E-Wallet
                    </option>
                    @if($summary['has_physical_items'])
                        <option value="cod" {{ old('payment_method') === 'cod' ? 'selected' : '' }}>
                            COD (Bayar di Tempat)
                        </option>
                    @endif
                </select>
            </div>
        </div>

        <div class="checkout-card">
            <h3>Catatan Pesanan</h3>

            <div class="checkout-field">
                <textarea name="notes" rows="3"
                          placeholder="Tambahkan catatan jika diperlukan...">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="checkout-card">
            <h3>Ringkasan Pembayaran</h3>

            <div class="checkout-row">
                <span>Subtotal Produk</span>
                <span>{{ $summary['formatted_subtotal'] }}</span>
            </div>

            <div class="checkout-row">
                <span>Biaya Pengiriman</span>
                <span>{{ $summary['formatted_shipping_cost'] }}</span>
            </div>

            <hr style="margin:15px 0;">

            <div class="checkout-row checkout-total">
                <span>Total Pembayaran</span>
                <span>{{ $summary['formatted_total_amount'] }}</span>
            </div>

            <label style="display:block;margin:15px 0;">
                <input type="checkbox" name="pay_now" value="1"
                       {{ old('pay_now') ? 'checked' : '' }}>
                Simulasikan pembayaran langsung setelah pesanan dibuat
            </label>

            <button type="submit" class="checkout-submit">
                Buat Pesanan Sekarang
            </button>
        </div>
    </form>
</div>

<script>
    const addressMode = document.getElementById('address_mode');
    const savedAddress = document.getElementById('saved_address');
    const newAddress = document.getElementById('new_address');

    function updateAddressForm() {
        if (!addressMode) return;

        const useSaved = addressMode.value === 'saved';

        savedAddress.style.display = useSaved ? 'block' : 'none';
        newAddress.style.display = useSaved ? 'none' : 'block';

        savedAddress.querySelectorAll('input').forEach(input => {
            input.disabled = !useSaved;
        });

        newAddress.querySelectorAll('input, textarea').forEach(input => {
            input.disabled = useSaved;
        });
    }

    if (addressMode) {
        addressMode.addEventListener('change', updateAddressForm);
        updateAddressForm();
    }
</script>
@endsection
