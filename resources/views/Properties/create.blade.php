@extends('layouts.app')
@section('title', 'Add Property')

@section('content')
<form method="POST" action="{{ route('properties.store') }}" class="bg-white p-6 rounded shadow-md max-w-lg">
  @csrf
  <div class="mb-4">
    <label class="block text-gray-700">Name</label>
    <input name="name" class="w-full border rounded p-2" required>
  </div>

  <div class="mb-4">
    <label class="block text-gray-700">Address</label>
    <input name="address" class="w-full border rounded p-2" required>
  </div>

  <div class="mb-4">
    <label class="block text-gray-700">Rooms</label>
    <input type="number" name="rooms" class="w-full border rounded p-2" required>
  </div>

  <div class="mb-4">
    <label class="block text-gray-700">Rent Amount</label>
    <input type="number" name="rent_amount" class="w-full border rounded p-2" step="0.01" required>
  </div>

  <div class="mb-4">
    <label class="block text-gray-700">Status</label>
    <select name="status" class="w-full border rounded p-2">
      <option value="available">Available</option>
      <option value="occupied">Occupied</option>
    </select>
  </div>

  <button class="bg-indigo-600 text-white px-4 py-2 rounded">Save</button>
</form>
@endsection
