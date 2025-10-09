@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<div class="container mx-auto p-6">
  <h2 class="text-2xl font-semibold mb-6">Admin Dashboard</h2>

  <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <div class="p-4 bg-indigo-100 text-indigo-700 rounded-lg shadow">
      <h3 class="text-sm">Properties</h3>
      <p class="text-2xl font-bold">{{ \App\Models\Property::count() }}</p>
    </div>
    <div class="p-4 bg-green-100 text-green-700 rounded-lg shadow">
      <h3 class="text-sm">Tenants</h3>
      <p class="text-2xl font-bold">{{ \App\Models\Tenant::count() }}</p>
    </div>
    <div class="p-4 bg-yellow-100 text-yellow-700 rounded-lg shadow">
      <h3 class="text-sm">Bookings</h3>
      <p class="text-2xl font-bold">{{ \App\Models\Booking::count() }}</p>
    </div>
    <div class="p-4 bg-red-100 text-red-700 rounded-lg shadow">
      <h3 class="text-sm">Payments</h3>
      <p class="text-2xl font-bold">{{ \App\Models\Payment::count() }}</p>
    </div>
  </div>
</div>
@endsection
