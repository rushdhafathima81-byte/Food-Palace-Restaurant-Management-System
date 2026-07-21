@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">

<div class="col-sm-12 col-lg-8">

<div class="card">


<div class="card-header">
    <h4 class="card-title">
        Edit Special Offer
    </h4>
</div>



<div class="card-body">


<form action="{{ route('specialoffers.update',$specialoffers->id) }}"
      method="POST"
      enctype="multipart/form-data">


@csrf
@method('PUT')



{{-- Title --}}
<div class="form-group mb-3">

<label class="form-label">
    Offer Title
</label>

<input
type="text"
name="title"
class="form-control"
value="{{ old('title',$specialoffers->title) }}">

@error('title')
<span class="text-danger">{{ $message }}</span>
@enderror

</div>




{{-- Current Image --}}
<div class="form-group mb-3">

<label class="form-label">
Current Image
</label>

<br>


@if($specialoffers->image)

<img src="{{ asset('dumy/'.$specialoffers->image) }}"
width="120"
class="img-thumbnail">


@else

<span class="text-muted">
No Image
</span>

@endif


</div>




{{-- Change Image --}}
<div class="form-group mb-3">

<label class="form-label">
Change Image
</label>


<input
type="file"
name="image"
class="form-control">


</div>





{{-- Description --}}
<div class="form-group mb-3">

<label class="form-label">
Description
</label>


<textarea
name="description"
rows="4"
class="form-control">{{ old('description',$specialoffers->description) }}</textarea>


</div>





{{-- Discount Type --}}
<div class="form-group mb-3">

<label class="form-label">
Discount Type
</label>


<select name="discount_type"
class="form-control">


<option value="percentage"
{{ old('discount_type',$specialoffers->discount_type)=='percentage'?'selected':'' }}>
Percentage
</option>



<option value="fixed_amount"
{{ old('discount_type',$specialoffers->discount_type)=='fixed_amount'?'selected':'' }}>
Fixed Amount
</option>


</select>


</div>





{{-- Discount Value --}}
<div class="form-group mb-3">

<label class="form-label">
Discount Value
</label>


<input
type="number"
step="0.01"
name="discount_value"
class="form-control"
value="{{ old('discount_value',$specialoffers->discount_value) }}">


</div>






{{-- Categories --}}
<div class="form-group mb-3">

<label class="form-label">
Applicable Categories
</label>


<select
name="categories[]"
class="form-control"
multiple>


@foreach($categories as $category)


<option value="{{ $category->id }}"
@if($specialoffers->categories->contains($category->id))
selected
@endif
>

{{ $category->name }}

</option>


@endforeach


</select>

</div>







{{-- Menu Items --}}
<div class="form-group mb-3">

<label class="form-label">
Applicable Menu Items
</label>


<select
name="menu_items[]"
class="form-control"
multiple>


@foreach($menuitems as $item)


<option value="{{ $item->id }}"
@if($specialoffers->menuItems->contains($item->id))
selected
@endif
>

{{ $item->name }}

</option>


@endforeach


</select>

</div>






{{-- Dates --}}
<div class="row">


<div class="col-md-6">

<label class="form-label">
Start Date
</label>


<input
type="date"
name="start_date"
class="form-control"
value="{{ old('start_date',$specialoffers->start_date) }}">


</div>




<div class="col-md-6">

<label class="form-label">
End Date
</label>


<input
type="date"
name="end_date"
class="form-control"
value="{{ old('end_date',$specialoffers->end_date) }}">


</div>


</div>






{{-- Status --}}
<div class="form-group mt-3 mb-4">


<label class="form-label">
Status
</label>


<select name="status"
class="form-control">


<option value="active"
{{ old('status',$specialoffers->status)=='active'?'selected':'' }}>
Active
</option>


<option value="inactive"
{{ old('status',$specialoffers->status)=='inactive'?'selected':'' }}>
Inactive
</option>


</select>


</div>





<button type="submit"
class="btn btn-primary">

Update Offer

</button>



<a href="{{ route('specialoffers.list') }}"
class="btn btn-danger">

Cancel

</a>


</form>


</div>


</div>

</div>

</div>


@endsection