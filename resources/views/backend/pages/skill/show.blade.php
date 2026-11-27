@extends('backend.layouts.backend-master')
@section('title', 'Skill Details')
@section('content')
    <div class="section-header">
        <h1>Skills</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('skills.index') }}">Skills</a></div>
            <div class="breadcrumb-item">Detail</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Skill Details</h2>
        <p class="section-lead">Preview all information for this portfolio skill.</p>

        <div class="row mt-sm-4">
            <div class="col-12 col-md-8 col-lg-7">
                <div class="card">
                    <div class="card-header">
                        <h4>{{ $skill->skill_name }}</h4>
                        <div class="card-header-action">
                            <a href="{{ route('skills.edit', $skill) }}" class="btn btn-warning">Edit</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-md">
                            <tr>
                                <th>Skill Name</th>
                                <td>{{ $skill->skill_name }}</td>
                            </tr>
                            <tr>
                                <th>Slug</th>
                                <td><code>{{ $skill->slug }}</code></td>
                            </tr>
                            <tr>
                                <th>Percentage</th>
                                <td>
                                    <div class="progress progress-sm mb-2">
                                        <div class="progress-bar" role="progressbar"
                                            style="width: {{ $skill->percentage }}%; background-color: {{ $skill->color }};"
                                            aria-valuenow="{{ $skill->percentage }}" aria-valuemin="0"
                                            aria-valuemax="100"></div>
                                    </div>
                                    <span>{{ $skill->percentage }}%</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Color</th>
                                <td>
                                    <span class="d-inline-block rounded mr-2"
                                        style="width: 16px; height: 16px; background-color: {{ $skill->color }};"></span>
                                    <code>{{ $skill->color }}</code>
                                </td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <div class="badge {{ $skill->status ? 'badge-success' : 'badge-danger' }}">
                                        {{ $skill->status ? 'Active' : 'Inactive' }}
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $skill->created_at->format('d M Y, H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $skill->updated_at->format('d M Y, H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="card-footer bg-whitesmoke text-md-right">
                        <a href="{{ route('skills.index') }}" class="btn btn-secondary">Back to List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
