<h3>Add Customers</h3>
<form action="{{ route ('castamer.update',$dataeditcastamer->customers_id) }}" method="POST">
    {{ csrf_field( ) }}
    @method('PUT')
    <label>nama:</label>
    <input type="text" name="name" value="{{$dataeditcastamer->name}}" required>
    <br>
     @if ($errors->has('name'))
    <span>{{ $errors->first('name')}}</span>   
    @endif
    <br>
    <label> Phone:</label>
    <input type="text" name="phone" value="{{$dataeditcastamer->phone}}" required>
    <br>
     @if ($errors->has('phone'))
    <span>{{ $errors->first('phone')}}</span>   
    @endif
    <br>
    <label>Alamat:</label>
    <textarea name="address">{{$dataeditcastamer->address}}</textarea>
    <br>
     @if ($errors->has('address'))
    <span>{{ $errors->first('address')}}</span>   
    @endif
    <br>
    <button type="submit">Update</button>
</form>
