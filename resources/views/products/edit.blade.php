@extends('layouts.app')
@section('title', 'Edit Product · ZAZA SCM')
@section('page_title', 'Edit Product')
@section('content')<div class="section-title mb-3">Edit Product</div>@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif<div class="card-clean p-4" style="max-width:720px"><form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('products._form')</form></div>@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const barcodeInput = document.querySelector('input[name="barcode"]');
        const previewContainer = document.getElementById('barcode-qr');
        const generateButton = document.getElementById('generate-barcode');
        const productId = '{{ $product->product_id }}';

        const renderBarcodePreview = () => {
            if (!previewContainer || !barcodeInput) {
                return;
            }

            previewContainer.innerHTML = '';
            const value = barcodeInput.value.trim();
            if (!value) {
                return;
            }
            new QRCode(previewContainer, {
                text: value,
                width: 180,
                height: 180,
            });
        };

        if (barcodeInput) {
            barcodeInput.addEventListener('input', renderBarcodePreview);
            renderBarcodePreview();
        }

        if (generateButton && barcodeInput) {
            generateButton.addEventListener('click', function () {
                barcodeInput.value = window.ZazaBarcodeHelpers.generateBarcodeValue(productId);
                renderBarcodePreview();
            });
        }
    });
</script>
@endpush
