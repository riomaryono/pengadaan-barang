@extends('layouts.app-vertical')

@section('page-title')
  <x-page-title-vertical :title="'Data User'" :btnBack="true" :redirect="'/user'"></x-page-title-vertical>
@endsection

@section('content')
  <div class="card">
    <div class="card-header">
        <h4 class="card-title">Detail Data User</h4>
    </div>
    <div class="card-content">
        <div class="card-body">
          <div class="data">
            <div class="fw-bold">Nama</div>
            <div class="fw-normal">{{ $user->name }}</div>
          </div>
          <div class="data mt-3">
            <div class="fw-bold">Email</div>
            <div class="fw-normal">{{ $user->email }}</div>
          </div>
          <div class="data mt-3">
            <div class="fw-bold">Alamat</div>
            <div class="fw-normal">{{ $user->address ?? '-' }}</div>
          </div>
          <div class="data mt-3">
            <div class="fw-bold">Role</div>
           <div class="fw-normal">
              @switch($user->role)
                @case('admin')
                  <span class="badge bg-light-success">Admin</span>
                  @break

                @case('sales')
                  <span class="badge bg-light-info">Sales</span>
                  @break

                @case('marketing')
                  <span class="badge bg-light-primary">Marketing</span>
                  @break

                @case('gudang')
                  <span class="badge bg-light-warning">Gudang</span>
                  @break

                @case('manager')
                  <span class="badge bg-light-danger">Manager</span>
                  @break

                @case('purchasing')
                  <span class="badge bg-light-secondary">Purchasing</span>
                  @break

                @case('finance')
                  <span class="badge bg-light-dark">Finance</span>
                  @break

                @default
                  <span class="badge bg-light">Unknown</span>
              @endswitch
            </div>

          </div>
        </div>
    </div>
  </div>
@endsection

@push('css')
  \
@endpush

@push('js')

@endpush
