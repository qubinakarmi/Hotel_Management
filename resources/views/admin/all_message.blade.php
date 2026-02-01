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
                    <h1 class="text-center">Contact Record</h1>
                    <table class="table table-striped table-hover">
                        <tr>
                            <td>Name</td>
                            <td>Email</td>
                            <td>Phone</td>
                            <td>Message</td>
                            <td>Send Email</td>
                           



                        </tr>
                        @foreach ($message as $message)
                            <tr>
                                <td> {{ $message->name }}</td>        
                                <td> {{ $message->email }}</td>
                                <td>{{ $message->phone }}</td>
                                <td>{{ $message->message }}</td>
                                <td><a class="btn btn-success" href="{{ url('send_mail',$message->id) }}">send mail</a></td>
        

                            </tr>
                        @endforeach
                    </table>
                </div>

                @include('admin.footer')
</body>

</html>
