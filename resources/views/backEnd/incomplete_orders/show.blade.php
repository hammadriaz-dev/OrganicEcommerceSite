@extends('backEnd.layouts.master')
@section('title','Incomplete Order Details')

@section('content')
<div class="container-fluid">

    <!-- Page Title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">
                    Incomplete Order Details
                </h4>
            </div>
        </div>
    </div>

    <div class="row order_page">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <!-- Customer Info -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="mb-3">Customer Information</h5>

                            <p class="mb-1">
                                <strong>Name:</strong> {{ $order->name ?? 'N/A' }}
                            </p>

                            <p class="mb-1">
                                <strong>Phone:</strong> {{ $order->phone ?? 'N/A' }}
                            </p>

                            <p class="mb-1">
                                <strong>Email:</strong> {{ $order->email ?? 'N/A' }}
                            </p>
                        </div>

                        <div class="col-md-6 text-md-end">
                            <h5 class="mb-3">Order Info</h5>

                            <p class="mb-1">
                                <strong>Date:</strong>
                                {{ date('d-m-Y', strtotime($order->created_at)) }}
                            </p>

                            <p class="mb-1">
                                <strong>Time:</strong>
                                {{ date('h:i:s a', strtotime($order->created_at)) }}
                            </p>

                            <span class="badge bg-danger">
                                INCOMPLETE
                            </span>
                        </div>
                    </div>

                    <!-- Products -->
                    <h5 class="mb-3">Products</h5>

                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th style="width:10%">Image</th>
                                    <th style="width:40%">Product</th>
                                    <th style="width:15%">Qty</th>
                                    <th style="width:15%">Price</th>
                                    <th style="width:20%">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php $total = 0; @endphp

                                @forelse($cartItems as $item)
                                    @php
                                        $subtotal = ($item['qty'] ?? 0) * ($item['price'] ?? 0);
                                        $total += $subtotal;
                                    @endphp

                                    <tr>
                                        <td>
                                            <img src="{{ asset($item['options']['image'] ?? 'default-product.png') }}"
                                                 width="60"
                                                 height="60"
                                                 class="rounded border"
                                                 style="object-fit:cover;">
                                        </td>

                                        <td>
                                            <strong>
                                                {{ $item['name'] ?? 'N/A' }}
                                            </strong>
                                        </td>

                                        <td>
                                            <span class="badge bg-info">
                                                {{ $item['qty'] ?? 0 }}
                                            </span>
                                        </td>

                                        <td>
                                            ৳ {{ number_format($item['price'] ?? 0, 2) }}
                                        </td>

                                        <td>
                                            <strong>
                                                ৳ {{ number_format($subtotal, 2) }}
                                            </strong>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            No Products Found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                            @if(!empty($cartItems))
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end">
                                        <strong>Total</strong>
                                    </td>
                                    <td>
                                        <strong>৳ {{ number_format($total, 2) }}</strong>
                                    </td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>

                    <!-- Back Button -->
                    <div class="mt-4">
                        <a href="{{ route('admin.incomplete_orders.index') }}"
                           class="btn btn-secondary rounded-pill">
                            ← Back to List
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
