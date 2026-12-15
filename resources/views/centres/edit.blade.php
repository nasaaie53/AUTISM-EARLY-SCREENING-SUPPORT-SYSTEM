@extends('layouts.app')

@section('title', 'Edit Special Education Centre')

@section('content')

    <section class="hero-banner hero-ngo">
        <div>
            <span class="hero-tag">Special Education Centre</span>

            <h1>Edit Centre</h1>

            <p>Update the information and services of the selected centre.</p>
        </div>

        <div class="hero-actions">
            <a href="{{ route('centre.index') }}"
               class="btn btn-outline">
                Back to Centres
            </a>
        </div>
    </section>

    <div class="card">

        <div class="card-head">
            <h2>Centre Information</h2>
        </div>

        <form action="{{ route('centre.update', $centre->centreID) }}"
              method="POST" class="crud-form">

            @csrf
            @method('PUT')

            <div class="crud-row-2">

                <div class="field">
                    <label for="centreName">Centre Name</label>

                    <input type="text"
                           id="centreName"
                           name="centreName"
                           value="{{ old('centreName', $centre->centreName) }}"
                           required>
                </div>

                <div class="field">
                    <label for="centreType">Centre Type</label>

                    <select id="centreType" name="centreType" required>

                        <option value="Public"
                            {{ old('centreType', $centre->centreType) == 'Public' ? 'selected' : '' }}>
                            Public
                        </option>

                        <option value="Private"
                            {{ old('centreType', $centre->centreType) == 'Private' ? 'selected' : '' }}>
                            Private
                        </option>

                    </select>
                </div>

            </div>

            <div class="field">
                <label for="centreAddress">Centre Address</label>

                <textarea id="centreAddress"
                          name="centreAddress"
                          rows="3"
                          required>{{ old('centreAddress', $centre->centreAddress) }}</textarea>
            </div>

            <div class="crud-row-2">

                <div class="field">
                    <label for="contactNumber">Contact Number</label>

                    <input type="tel"
                           id="contactNumber"
                           name="contactNumber"
                           value="{{ old('contactNumber', $centre->contactNumber) }}"
                           required>
                </div>

                <div class="field">
                    <label for="emailAddress">Email Address</label>

                    <input type="email"
                           id="emailAddress"
                           name="emailAddress"
                           value="{{ old('emailAddress', $centre->emailAddress) }}"
                           required>
                </div>

            </div>

            <div class="field">
                <label for="services">Services Provided</label>

                <textarea id="services"
                          name="services"
                          rows="5"
                          required>{{ old('services', $centre->services) }}</textarea>
            </div>

            <div class="crud-actions">

                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>

                <a href="{{ route('centre.index') }}"
                   class="btn btn-outline">
                    Cancel
                </a>

            </div>

        </form>

    </div>

@endsection