@extends('layouts.admin')

@section('title','Add Trainer')

@section('content')

<div class="container-fluid">

    <div class="row">

        <div class="col-lg-10 mx-auto">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <h4>

                        <i class="bi bi-person-plus-fill"></i>

                        Add Trainer

                    </h4>

                </div>

                <div class="card-body">

                    @if($errors->any())

                    <div class="alert alert-danger">

                        <ul class="mb-0">

                            @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                    @endif

                    <form
                        action="{{ route('trainers.store') }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <div class="row">

                            <!-- Name -->

                            <div class="col-md-6 mb-3">

                                <label>Name</label>

                                <input
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    class="form-control">

                            </div>

                            <!-- Email -->

                            <div class="col-md-6 mb-3">

                                <label>Email</label>

                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control">

                            </div>

                            <!-- Password -->

                            <div class="col-md-6 mb-3">

                                <label>Password</label>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control">

                            </div>

                            <!-- Phone -->

                            <div class="col-md-6 mb-3">

                                <label>Phone</label>

                                <input
                                    type="text"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    class="form-control">

                            </div>

                            <!-- Specialization -->

                            <div class="col-md-6 mb-3">

                                <label>Specialization</label>

                                <input
                                    type="text"
                                    name="specialization"
                                    value="{{ old('specialization') }}"
                                    class="form-control">

                            </div>

                            <!-- Qualification -->

                            <!-- <div class="col-md-6 mb-3">

                                <label>Qualification</label>

                                <input
                                    type="text"
                                    name="qualification"
                                    value="{{ old('qualification') }}"
                                    class="form-control">

                            </div> -->

                            <!-- Experience -->

                            <div class="col-md-6 mb-3">

                                <label>Experience (Years)</label>

                                <input
                                    type="number"
                                    name="experience"
                                    value="{{ old('experience') }}"
                                    class="form-control">

                            </div>

                            <!-- Salary -->

                            <!-- <div class="col-md-6 mb-3">

                                <label>Salary</label>

                                <input
                                    type="number"
                                    name="salary"
                                    value="{{ old('salary') }}"
                                    class="form-control">

                            </div> -->

                            <!-- Joining Date -->

                            <!-- <div class="col-md-6 mb-3">

                                <label>Joining Date</label>

                                <input
                                    type="date"
                                    name="joining_date"
                                    value="{{ date('Y-m-d') }}"
                                    class="form-control">

                            </div> -->

                            <!-- Status -->

                            <div class="col-md-6 mb-3">

                                <label>Status</label>

                                <select
                                    name="status"
                                    class="form-select">

                                    <option value="1">Active</option>

                                    <option value="0">Inactive</option>

                                </select>

                            </div>

                            <!-- Photo -->

                            <!-- <div class="col-md-6 mb-3">

                                <label>Photo</label>

                                <input
                                    type="file"
                                    name="photo"
                                    class="form-control"
                                    accept="image/*"
                                    onchange="previewImage(event)">

                            </div>

                            <div class="col-md-6 mb-3 text-center">

                                <img
                                    id="preview"
                                    src="https://placehold.co/150x150"
                                    class="img-thumbnail"
                                    width="150">

                            </div> -->

                            <!-- Address -->

                            <div class="col-md-12 mb-3">

                                <label>Address</label>

                                <textarea
                                    name="address"
                                    rows="4"
                                    class="form-control">{{ old('address') }}</textarea>

                            </div>

                        </div>

                        <hr>

                        <button class="btn btn-success">

                            <i class="bi bi-check-circle"></i>

                            Save Trainer

                        </button>

                        <a
                            href="{{ route('trainers.index') }}"
                            class="btn btn-secondary">

                            Cancel

                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

function previewImage(event){

    document.getElementById("preview").src=

    URL.createObjectURL(event.target.files[0]);

}

</script>

@endsection