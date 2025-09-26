<h3>Products</h3>
<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Name</th>
            <th>category</th>
            <th>Price</th>
            <th>Strock</th>
            <th>Status</th>
            <th>Image</th>
            <th>
          <a href="{{route('products.create')}}" > + Create Products</a>
            </th>
        </tr>
    </thead>
    <tbody>
        @foreach ($products as $q )
        <tr>
            <td>{{$loop->iteration}}</td>
            <td>{{$q->name}}</td>
            <td>{{$q->categories->name ??'-'}}</td>
            <td>{{number_format($q->price,0,',','.')}}</td>
            <td>{{$q->stock}}</td>
            <td>{{ucfirst($q->status)}}</td>
            <td>
                @if ($q->Image)
                <img src="{{ asset('storage/'.$q->image)}}" width="60">
                @else

                -
                
                @endif
            </td>
            <td>
                <form action="" method="POST" style="display:inline">
                    {{ csrf_field()}}
                    @method('DELETE')
                    <a href="">Edit</a>
                    <button type="submit" onclick="return confirm('Are you sure want to delete this Products?')">Delete</button>
                </form>
            </td>
        
        @endforeach



    </tbody>
</table>