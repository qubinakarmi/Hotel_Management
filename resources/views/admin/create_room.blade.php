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

                <div class="div_center">
                    <h1 style="font-size:30px; font-width:bold;">Add Rooms</h1>

                    <form action="{{ url('add_room') }}" enctype="multipart/form-data" method="POST">
                        @csrf
                        <div class="div_deg">
                            <label for="">Room Title</label>
                            <input type="text" name="title">
                        </div>



                        <div class="div_deg">
                            <label for="">Descriptiom</label>
                            <textarea name="description"></textarea>
                        </div>
                        <div class="div_deg">
                            <label for="">price</label>
                            <input type="text" name="price">
                        </div>
                        <div class="div_deg">
                            <label for="">Room Type</label>
                            <select name="type" id="">
                                <option selected value="Regular">Regular</option>
                                <option value="premium">Premium</option>
                                <option value="delux">Delux</option>


                            </select>
                        </div>


                        <div class="div_deg">
                            <label for="">Free Wifi</label>
                            <select name="wifi" id="">
                                <option selected value="yes">Yes</option>
                                <option value="no">No</option>


                            </select>
                        </div>

                        <div class="div_deg"><label for="">Upload Image</label>
                            <input type="file" name="image" id="">
                        </div>

                        <div class="div_deg">
                            <input class="btn btn-primary" type="submit" value="Add Room">
                        </div>

                    </form>
                </div>



            </div>
        </div>

    </div>

    @include('admin.footer')
</body>

</html>
