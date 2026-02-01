<!DOCTYPE html>
<html>

<head>

    @include('admin.css')
    <style>
        label {
            display: inline-block;
            width: 200px;
        }

        .div_deg {
            padding-top: 30px;
        }

        .div_center {
            text-align: center;
            padding-top: 40px;

        }
    </style>

</head>

<body>
    @include('admin.header')
    @include('admin.sidebar')
    <!-- Sidebar Navigation end-->
    <div class="page-content">
        <div class="page-header">
            <div class="container-fluid">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <tr>
                            <td>Room Title</td>
                            <td>Image</td>
                            <td>Descriptiom</td>
                            <td>Price</td>
                            <td>wifi</td>
                            <td>Room Type</td>
                            <td>Delete</td>
                            <td>Edit</td>



                        </tr>
                        @foreach ($data as $data)
                            <tr>
                                <td> {{ $data->room_title }}</td>
                                <td><img width="100" src="room/{{ $data->image }}" alt=""></td>
                                <td> {{ Str::limit($data->description, 150) }}</td>
                                <td> {{ $data->price }}</td>
                                <td>{{ $data->wifi }}</td>
                                <td>{{ $data->room_type }}</td>
                                <td><a onclick="return confirm('Are you sure you want to delete room?')"
                                        href="{{ url('room_delete', $data->id) }}" class="btn btn-danger">Delete</a></td>

                                <td><a 
                                        href="{{ url('room_update', $data->id) }}" class="btn btn-warning">Edit</a></td>

                            </tr>
                        @endforeach
                    </table>
                </div>

                @include('admin.footer')
</body>

</html>
