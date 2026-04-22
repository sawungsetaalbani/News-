@extends('layouts.admin')

@section('content')

<div class="row">

<div class="col-md-4">

<div class="card card-primary card-outline">

<div class="card-body box-profile">

<div class="text-center">
<img class="profile-user-img img-fluid img-circle"
     src="{{ asset('images/profile_picture/default.png') }}"
     alt="User profile picture">
</div>

<h3 class="profile-username text-center">Admin</h3>

<p class="text-muted text-center">Website Administrator</p>

<ul class="list-group list-group-unbordered mb-3">

<li class="list-group-item">
<b>Posts</b> <a class="float-right">120</a>
</li>

<li class="list-group-item">
<b>Followers</b> <a class="float-right">543</a>
</li>

<li class="list-group-item">
<b>Following</b> <a class="float-right">321</a>
</li>

</ul>

<a href="#" class="btn btn-primary btn-block">
<b>Edit Profile</b>
</a>

</div>

</div>

</div>


<div class="col-md-8">

<div class="card">

<div class="card-header">
<h3 class="card-title">Profile Information</h3>
</div>

<div class="card-body">

<form>

<div class="form-group">
<label>Full Name</label>
<input type="text" class="form-control" value="Admin User">
</div>

<div class="form-group">
<label>Email</label>
<input type="email" class="form-control" value="admin@email.com">
</div>

<div class="form-group">
<label>Username</label>
<input type="text" class="form-control" value="admin">
</div>

<div class="form-group">
<label>Password</label>
<input type="password" class="form-control" placeholder="••••••••">
</div>

<div class="form-group">
<label>Bio</label>
<textarea class="form-control" rows="3">Administrator website</textarea>
</div>

<button type="submit" class="btn btn-success">
Update Profile
</button>

</form>

</div>

</div>

</div>

</div>

@endsection