<h3>Add Category</h3>
<form action="{{ route ('category.update',$dataeditcategory->categories_id) }}" method="POST">
    {{ csrf_field( ) }}
    @method('PUT')
    <label>nama:</label>
    <input type="text" name="name" value="{{$dataeditcategory->name}}" required>
    <br>
     @if ($errors->has('name'))
    <span>{{ $errors->first('name')}}</span>   
    @endif
    <br>
    <label>description:</label>
    <textarea name="description">{{$dataeditcategory->description}}</textarea>
    <br>
     @if ($errors->has('description'))
    <span>{{ $errors->first('description')}}</span>   
    @endif
    <br>
    <button type="submit">Update</button>
</form>

