@extends('admin.layout.app')

@section('main.content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">

                            <div class="card-header">
                                <h4 class="card-title">Update About Group Profile</h4>
                            </div>

                            <form action="{{ route('admin.about-group-profile.update') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                {{-- Hidden ID --}}
                                <input type="hidden" name="id" value="{{ $data->id }}">

                                <div class="card-body">
                                    <div class="row gy-4">

                                        {{-- Title --}}
                                        <div class="col-md-6">
                                            <label class="form-label">Title</label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ $data->title }}">
                                        </div>

                                        {{-- Sub Title --}}
                                        <div class="col-md-6">
                                            <label class="form-label">Sub Title</label>
                                            <input type="text" name="sub_title" class="form-control"
                                                value="{{ $data->sub_title }}">
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">Description</label>
                                            <textarea name="desc" class="form-control" rows="3">{{ $data->group_desc }}</textarea>
                                        </div>

                                        {{-- SECTION 1 --}}
                                        <div class="col-12">
                                            <h5 class="mt-3">Section 1</h5>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Section 1 Title</label>
                                            <input type="text" name="section1_title" class="form-control"
                                                value="{{ $data->section1_title }}">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Section 1 Image</label>
                                            <input type="file" name="section1_img" class="form-control"
                                                onchange="previewImage(this,'preview1')">

                                            <img id="preview1" src="{{ $data->section1_img }}" class="mt-2 rounded"
                                                width="120">
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label">Section 1 Description</label>
                                            <textarea name="section1_desc" class="form-control" rows="3">{{ $data->section1_desc }}</textarea>
                                        </div>

                                        {{-- SECTION 2 --}}
                                        <div class="col-12">
                                            <h5 class="mt-4">Section 2</h5>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Section 2 Title</label>
                                            <input type="text" name="section2_title" class="form-control"
                                                value="{{ $data->section2_title }}">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Section 2 Image</label>
                                            <input type="file" name="section2_img" class="form-control"
                                                onchange="previewImage(this,'preview2')">

                                            <img id="preview2" src="{{ $data->section2_img }}" class="mt-2 rounded"
                                                width="120">
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label">Section 2 Description</label>
                                            <textarea name="section2_desc" class="form-control" rows="3">{{ $data->section2_desc }}</textarea>
                                        </div>

                                    </div>

                                    <div class="mt-4">
                                        <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a>
                                        <button type="submit" class="btn btn-success">Update</button>
                                    </div>

                                </div>
                            </form>

                        </div>
                    </div>
                </div>

            </div>
        </div>

        @include('admin.layout.footer')
    </div>
@endsection
