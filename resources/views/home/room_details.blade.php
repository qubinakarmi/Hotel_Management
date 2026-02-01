<!DOCTYPE html>
<html lang="en">

<head>
    <base href="/public">
    @include('home.css');
    <style>
        label {
            display: inline-block;
            width: 200ox;
        }

        input {
            width: 100%;
        }
    </style>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">


</head>
<!-- body -->

<body class="main-layout">
    <!-- loader  -->
    <div class="loader_bg">
        <div class="loader"><img src="images/loading.gif" alt="#" /></div>
    </div>
    <!-- end loader -->
    <!-- header -->
    @include('home.header');




    <div class="our_room">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="titlepage">
                        <h2>Our Room</h2>
                        <p>Lorem Ipsum available, but the majority have suffered </p>
                    </div>
                </div>
            </div>
            <div class="row">



                <div class="col-md-8">
                    <div id="serv_hover" class="room">
                        <div class="room_img">
                            <figure><img style="height:300px; width:800px; margin:10px;" src="room/{{ $room->image }}"
                                    alt="#" /></figure>
                        </div>
                        <div class="bed_room">
                            <h2>{{ $room->room_title }}</h2>
                            <h3 style="padding: 12px;">Description:{{ Str::limit($room->description, 100) }} </h3>
                            <h3 style="padding: 12px;">Price:{{ $room->price }}</h3>
                            <h3 style="padding: 12px;">Wifi:{{ $room->wifi }}</h3>
                            <h3 style="padding: 12px;">Room Type:{{ $room->room_type }}</h3>

                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <h1 style="font-size: 40px!important;">Book Room</h1>
                    @if ($errors)
                        @foreach ($errors->all() as $errors)
                            <li>
                                <div class="alert alert-danger" role="alert"> {{ $errors }} </div>
                            </li>
                        @endforeach
                    @endif

                    @if (session('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>{{ session('message') }}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif



                    
                    <form action="{{ url('add_booking', $room->id) }}" method="POST">
                        @csrf
                        <div>
                            <label for=""> Name</label>
                            <input type="text" name="name"
                                @if (Auth::id()) value="{{ Auth::user()->name }}" @endif required>
                        </div>

                        <div>
                            <label for=""> Email</label>
                            <input type="email" name="email"
                                @if (Auth::id()) value="{{ Auth::user()->email }}" @endif required>
                        </div>

                        <div>
                            <label for=""> Phone</label>
                            <input type="number" name="phone" required>
                        </div>

                        <div>
                            <label for=""> Start Date</label>
                            <input type="date" name="startDate" id="startDate" required>
                        </div>

                        <div>
                            <label for=""> End Date</label>
                            <input type="date" name="endDate" id="endDate" required>
                        </div>

                        <div style="padding-top:20px;">

                            <input class="btn btn-primary" type="submit" value="Book Room" >
                        </div>
                    </form>




                </div>


            </div>
        </div>
    </div>


    <!--  footer -->
    @include('home.footer')

    <script type="text/javascript">
        $(function() {
            var dtToday = new Date();

            var month = dtToday.getMonth() + 1;

            var day = dtToday.getDate();

            var year = dtToday.getFullYear();

            if (month < 10)
                month = '0' + month.toString();

            if (day < 10)
                day = '0' + day.toString();

            var maxDate = year + '-' + month + '-' + day;
            $('#startDate').attr('min', maxDate);
            $('#endDate').attr('min', maxDate);

        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

</body>

</html>
