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

        .table_deg th,
        .table_deg td {
            text-align: center;
            vertical-align: middle;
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
                    <table class="table table-striped table-hover table_deg text-center">
                        <tr>
                            <td>Room Id</td>
                            <td>Name</td>
                            <td>Email</td>
                            <td>Phone</td>
                            <td>Start Date</td>
                            <td>End Date</td>
                            <td>Status</td>

                            <td>Room Title</td>
                            <td>Image</td>
                            <td>Descriptiom</td>
                            <td>Price</td>
                            <td>wifi</td>
                            <td>Room Type</td>
                            <td>Delete</td>
                            <td>Action</td>


                        </tr>

                        @foreach ($data as $data)
                            <tr>
                                <td>{{ $data->room_id }}</td>
                                <td>{{ $data->name }}</td>
                                <td>{{ $data->email }}</td>
                                <td>{{ $data->phone }}</td>
                                <td>{{ $data->start_date }}</td>
                                <td>{{ $data->end_date }}</td>
                                <td>
                                    @if ($data->status == 'approve')
                                        
                                        <span style="color:rgb(0, 200, 255);">aproved</span>
                                        
                                    @endif
                                    @if ($data->status == 'reject')
                                        
                                        <span style="color:red;">rejected</span>
                                        
                                    @endif
                                      @if ($data->status == 'waiting')
                                        
                                        <span style="color:yellow;">waiting</span>
                                        
                                    @endif


                                </td>

                                <td>{{ $data->room->room_title }}</td>
                                <td><img width="400" src="room/{{ $data->room->image }}" alt=""></td>
                                <td> {{ Str::limit($data->room->description, 150) }}</td>
                                <td> {{ $data->room->price }}</td>
                                <td>{{ $data->room->wifi }}</td>
                                <td>{{ $data->room->room_type }}</td>
                                <td><a onclick="return confirm('Are you sure you want to delete room?')"
                                        href="{{ url('bookings_delete', $data->id) }}"
                                        class="btn btn-danger">Delete</a>
                                </td>



                                <td><a href="{{ url('bookings_approved', $data->id) }}" class="btn btn-success"
                                        style="margin: 10px;">Approved</a>

                                    <a href="{{ url('bookings_rejected', $data->id) }}"
                                        class="btn btn-warning">Rejected</a>
                                </td>




                            </tr>
                        @endforeach

                    </table>
                </div>

                @include('admin.footer')
</body>

</html>
