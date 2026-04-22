@extends('layouts.admin')

@section('content')

<div class="row">

<div class="col-lg-3 col-6">
<div class="small-box bg-info">

<div class="inner">
<h3>{{ $totalPosts }}</h3>
<p>Total Posts</p>
</div>

<div class="icon">
<i class="fas fa-newspaper"></i>
</div>

<a href="{{ route('news.index') }}" class="small-box-footer">
    More info
    <i class="fas fa-arrow-circle-right"></i>
</a>

</div>
</div>


<div class="col-lg-3 col-6">
<div class="small-box bg-success">

<div class="inner">
<h3>{{ $totalUsers }}</h3>
<p>Total Users</p>
</div>

<div class="icon">
<i class="fas fa-users"></i>
</div>

<a href="#" class="small-box-footer">
More info
<i class="fas fa-arrow-circle-right"></i>
</a>

</div>
</div>


<div class="col-lg-3 col-6">
<div class="small-box bg-warning">

<div class="inner">
<h3>0</h3>
<p>Comments</p>
</div>

<div class="icon">
<i class="fas fa-comments"></i>
</div>

<a href="#" class="small-box-footer">
More info
<i class="fas fa-arrow-circle-right"></i>
</a>

</div>
</div>


<div class="col-lg-3 col-6">
<div class="small-box bg-danger">

<div class="inner">
<h3>0</h3>
<p>Visitors</p>
</div>

<div class="icon">
<i class="fas fa-chart-pie"></i>
</div>

<a href="#" class="small-box-footer">
More info
<i class="fas fa-arrow-circle-right"></i>
</a>

</div>
</div>

</div>

@endsection