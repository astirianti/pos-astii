<h3>Customers</h3>
<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Phone</th>
            <th>Alamat</th>
            <th>
                <a href="{{route('castamer.create')}}">+ Create Customers</a>
            </th>
        </tr>
    </thead>

  <tbody>
        @foreach ($customers as $g )
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $g->name }}</td>
            <td>{{ $g->phone}}</td>
            <td>{{ $g->address}}</td>
            <td>
                <form action="{{ route('castamer.destroy', $g->customers_id )}}" method="POST" style="display:inline">
                 {{ csrf_field() }}   
                 @method('DELETE')
                 <a href="{{ route('castamer.edit',$g->customers_id )}}">Edit</a>
                 <button type="submit" onclick="return confirm('Are you sure want to delete this category?')">Delete</button>
                </form>
            </td>
            </tr>
@endforeach
    </tbody>
</table>