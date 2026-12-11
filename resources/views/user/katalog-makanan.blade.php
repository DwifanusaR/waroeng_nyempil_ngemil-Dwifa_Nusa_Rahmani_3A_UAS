
@extends('layout.user')

@section('title', 'Katalog Makanan - Waroeng Nyempil Ngemil')

@section('content')

    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title wow fadeInRight"
                     data-wow-duration="1s"
                     data-wow-delay="0.3s"
                     data-wow-offset="0">

                    <h1>Katalog Makanan</h1>

                    <ul>
                        <li><a href="{{ route('user.beranda') }}">Home</a></li>
                        <li>Katalog Makanan</li>
                    </ul>

                </div>
            </div>
        </div>
    </section>
    <!-- END SECTION TOP -->

    <!-- START KATALOG MAKANAN -->
    <section class="section-padding">
        <div class="container">

                    <!-- FORM PENCARIAN MAKANAN -->
            <div class="catalog-search">

                <form action="{{ route('user.katalog-makanan') }}"
                      method="GET"
                      class="catalog-search-form">

                    <div class="catalog-search-input">
                        <i class="fa fa-search"></i>

                        <input type="text"
                               name="search"
                               value="{{ $search ?? '' }}"
                               placeholder="Cari makanan favoritmu..."
                               autocomplete="off">

                        @if (!empty($search))
                            <a href="{{ route('user.katalog-makanan') }}"
                               class="search-clear">
                                <i class="fa fa-times"></i>
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="catalog-search-button">
                        Cari
                    </button>

                </form>

            </div>


            <!-- TOMBOL KERANJANG -->
            <div class="text-end mb-4">
                <a href="{{ route('user.keranjang.index') }}" class="btn_one">
                    <i class="fa fa-shopping-cart"></i>
                    Keranjang
                    (<span id="total-item-keranjang">{{ collect(session('keranjang', []))->sum('jumlah') }}</span>)
                </a>
            </div>

            <!-- INFORMASI PENCARIAN -->
                 @if (!empty($search))
            <div class="mb-4 text-center">
                <h4>Hasil Pencarian: "{{ $search }}"</h4>
                <p>Berikut makanan yang sesuai dengan pencarian kamu.</p>
            </div>
             @endif

           <div class="row justify-content-center">

                @forelse ($menu as $item)

                    @php
                        $jumlahKeranjang = session('keranjang')[$item->id_menu]['jumlah'] ?? 0;
                    @endphp

                    <div class="col-lg-4 col-sm-6 col-xs-12">
                        <div class="single_course"
                             data-cart-card
                             data-csrf="{{ csrf_token() }}"
                             data-menu-id="{{ $item->id_menu }}"
                             data-store-url="{{ route('user.keranjang.store', $item->id_menu) }}"
                             data-update-url="{{ route('user.keranjang.update', $item->id_menu) }}"
                             data-destroy-url="{{ route('user.keranjang.destroy', $item->id_menu) }}"
                             data-stok="{{ $item->stok }}">

                            <div class="single_c_img">
                                <img src="{{ $item->gambar_url }}"
                                     class="img-fluid"
                                     alt="{{ $item->nama_menu }}" />

                    
                            </div>

                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>

                            <h4>
                                <a href="#">{{ $item->nama_menu }}</a>
                            </h4>

                           
                            <div class="price">
                                Harga - Rp{{ number_format($item->harga, 0, ',', '.') }}
                            </div>

                            <div class="mt-3">

                                @if ($item->stok > 0)

                                    <div class="cart-control">

                                        @if ($jumlahKeranjang > 0)

                                            <div class="quantity-selector">
                                                <button type="button"
                                                        class="quantity-btn"
                                                        data-cart-action="minus">
                                                    −
                                                </button>

                                                <span class="quantity-number">
                                                    {{ $jumlahKeranjang }}
                                                </span>

                                                <button type="button"
                                                        class="quantity-btn"
                                                        data-cart-action="plus"
                                                        {{ $jumlahKeranjang >= $item->stok ? 'disabled' : '' }}>
                                                    +
                                                </button>
                                            </div>

                                        @else

                                            <form class="add-cart-form"
                                                  method="POST">
                                                @csrf

                                                <button type="submit"
                                                        class="btn_one w-100">
                                                    <i class="fa fa-shopping-cart"></i>
                                                    Tambah ke Keranjang
                                                </button>
                                            </form>

                                        @endif

                                    </div>

                                    <small class="d-block text-center mt-2">
                                        Stok tersedia: {{ $item->stok }}
                                    </small>

                                @else

                                    <button type="button"
                                            class="btn btn-secondary w-100"
                                            disabled>
                                        Stok Habis
                                    </button>

                                @endif

                            </div>

                        </div>
                    </div>
                    <!-- END COL -->

                @empty

                    <div class="col-12 text-center">
                        @if (!empty($search))
                            <p>Makanan "{{ $search }}" tidak ditemukan.</p>
                        @else
                            <p>Belum ada makanan yang tersedia.</p>
                        @endif
                    </div>

                @endforelse

            </div>
            <!-- END ROW -->

        </div>
        <!-- END CONTAINER -->
    </section>
    <!-- END KATALOG MAKANAN -->

    <!-- TOAST NOTIFICATION -->
    <div id="cart-toast" class="cart-toast"></div>

    <style>
        .quantity-selector {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            min-height: 44px;
            padding: 4px;
            background: #70442f;
            border-radius: 30px;
            color: white;
        }

        .quantity-btn {
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 50%;
            background: #fff4e8;
            color: #70442f;
            font-size: 22px;
            font-weight: bold;
            cursor: pointer;
        }

        .quantity-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .quantity-number {
            font-size: 16px;
            font-weight: bold;
            color: white;
        }

        .cart-toast {
            position: fixed;
            right: 25px;
            bottom: 25px;
            z-index: 99999;
            background: #70442f;
            color: white;
            padding: 13px 20px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            opacity: 0;
            visibility: hidden;
            transform: translateY(15px);
            transition: all 0.25s ease;
            font-size: 14px;
        }

        .cart-toast.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

         /* PENCARIAN KATALOG */

            .catalog-search {
                max-width: 650px;
                margin: 0 auto 35px;
            }

            .catalog-search-form {
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .catalog-search-input {
                display: flex;
                align-items: center;
                flex: 1;
                background: #FFF4E8;
                border: 1px solid #70432E;
                border-radius: 12px;
                padding: 0 16px;
                min-height: 48px;
            }

            .catalog-search-input i {
                color: #70432E;
                margin-right: 10px;
            }

            .catalog-search-input input {
                width: 100%;
                border: none;
                outline: none;
                background: transparent;
                color: #3C2113;
                font-size: 14px;
            }

            .catalog-search-input input::placeholder {
                color: #9b806d;
            }

            .search-clear {
                color: #70432E;
                margin-left: 10px;
            }

            .catalog-search-button {
                background: #3C2113;
                color: #FFF4E8;
                border: 1px solid #3C2113;
                border-radius: 12px;
                padding: 13px 25px;
                font-weight: 700;
                cursor: pointer;
                transition: background-color 0.2s ease;
            }

            .catalog-search-button:hover {
                background: #70432E;
            }

    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const toast = document.getElementById('cart-toast');
            let toastTimer;

            function showToast(message, success = true) {
                clearTimeout(toastTimer);

                toast.textContent = (success ? '✓ ' : '⚠ ') + message;
                toast.style.background = success ? '#70442f' : '#b83232';

                toast.classList.add('show');

                toastTimer = setTimeout(function () {
                    toast.classList.remove('show');
                }, 1700);
            }

            function getCsrfToken(card) {
                return card.dataset.csrf;
            }

            function updateTotalKeranjang(totalItem) {
                const total = document.getElementById('total-item-keranjang');

                if (total) {
                    total.textContent = totalItem;
                }
            }

            async function sendRequest(url, method, data, card) {
                const token = getCsrfToken(card);

                const options = {
                    method: method,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': token
                    }
                };

                if (data) {
                    options.headers['Content-Type'] = 'application/json';
                    options.body = JSON.stringify(data);
                }

                const response = await fetch(url, options);
                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Terjadi kesalahan.');
                }

                return result;
            }

            function renderQuantity(card, jumlah) {
                const control = card.querySelector('.cart-control');
                const stok = parseInt(card.dataset.stok);

                if (jumlah <= 0) {
                    control.innerHTML = `
                        <form class="add-cart-form" method="POST">
                            <button type="submit" class="btn_one w-100">
                                <i class="fa fa-shopping-cart"></i>
                                Tambah ke Keranjang
                            </button>
                        </form>
                    `;
                    return;
                }

                control.innerHTML = `
                    <div class="quantity-selector">
                        <button type="button"
                                class="quantity-btn"
                                data-cart-action="minus">
                            −
                        </button>

                        <span class="quantity-number">${jumlah}</span>

                        <button type="button"
                                class="quantity-btn"
                                data-cart-action="plus"
                                ${jumlah >= stok ? 'disabled' : ''}>
                            +
                        </button>
                    </div>
                `;
            }

            async function addMenu(card) {
                try {
                    const result = await sendRequest(
                        card.dataset.storeUrl,
                        'POST',
                        null,
                        card
                    );

                    renderQuantity(card, result.jumlah);
                    updateTotalKeranjang(result.total_item);
                    showToast(result.message);

                } catch (error) {
                    showToast(error.message, false);
                }
            }

            async function changeQuantity(card, action) {
                const quantityElement = card.querySelector('.quantity-number');
                const jumlahSekarang = parseInt(quantityElement.textContent);

                try {
                    let result;

                    if (action === 'plus') {
                        result = await sendRequest(
                            card.dataset.storeUrl,
                            'POST',
                            null,
                            card
                        );

                    } else {
                        const jumlahBaru = jumlahSekarang - 1;

                        if (jumlahBaru <= 0) {
                            result = await sendRequest(
                                card.dataset.destroyUrl,
                                'DELETE',
                                null,
                                card
                            );

                        } else {
                            result = await sendRequest(
                                card.dataset.updateUrl,
                                'PATCH',
                                { jumlah: jumlahBaru },
                                card
                            );
                        }
                    }

                    renderQuantity(card, result.jumlah);
                    updateTotalKeranjang(result.total_item);

                    if (action === 'plus') {
                        showToast(result.message);
                    }

                } catch (error) {
                    showToast(error.message, false);
                }
            }

            document.addEventListener('submit', function (event) {
                const form = event.target.closest('.add-cart-form');

                if (!form) return;

                event.preventDefault();

                const card = form.closest('[data-cart-card]');

                addMenu(card);
            });

            document.addEventListener('click', function (event) {
                const button = event.target.closest('[data-cart-action]');

                if (!button) return;

                const card = button.closest('[data-cart-card]');

                changeQuantity(card, button.dataset.cartAction);
            });

        });
    </script>

@endsection
