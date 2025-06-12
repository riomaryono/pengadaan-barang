@extends('layouts.app-vertical')

@section('page-title')
  <x-page-title-vertical :title="'Dashboard Gudang'" :btnBack="false"></x-page-title-vertical>
@endsection

@section('content')

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="text-center mb-4">
          <img src="{{ asset('/img/logo/logo.png') }}" alt="Logo PT Mitra Bangunan Abadi" style="height: 80px;">
          <h2 class="mt-3 mb-2">Selamat Datang di Sistem Manajemen Gudang</h2>
          <h3 class="text-primary">{{ Auth::user()->name }}</h3>
          <p class="text-muted">PT Mitra Bangunan Abadi</p>
        </div>

       
      </div>
    </div>
    
   
  </div>
</div>

@endsection

@push('css')
<style>
  .text-primary {
    color: #2c5fa8 !important;
  }
  .bg-light-primary {
    background-color: rgba(44, 95, 168, 0.1) !important;
  }
  .bg-light-warning {
    background-color: rgba(255, 193, 7, 0.1) !important;
  }
  .bg-light-danger {
    background-color: rgba(220, 53, 69, 0.1) !important;
  }
  .bg-light-success {
    background-color: rgba(40, 167, 69, 0.1) !important;
  }
  .card {
    border-radius: 10px;
    border: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    transition: transform 0.3s;
  }
  .card:hover {
    transform: translateY(-5px);
  }
</style>
@endpush

@push('js')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    console.log('Warehouse dashboard loaded');
    // Anda bisa menambahkan script untuk chart/graph di sini
  });
</script>
@endpush