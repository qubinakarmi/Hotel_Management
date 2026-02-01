<!DOCTYPE html>
<html>

<head>
    <base href="/public">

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
                

                <center>
                    <h1>Mail send to {{ $data->name }}</h1>
                </center>

                <div class="div_center">
                    <h1 style="font-size:30px; font-width:bold;">Add Rooms</h1>

                    <form action="{{ url('mail',$data->id) }}" enctype="multipart/form-data" method="POST">
                        @csrf
                        <div class="div_deg">
                            <label for="">Greeting</label>
                            <input type="text" name="greeting">
                        </div>



                        <div class="div_deg">
                            <label for="">Mail Body</label>
                            <textarea name="body"></textarea>
                        </div>
                        <div class="div_deg">
                            <label for="">Action Text</label>
                            <input type="text" name="action_text">
                        </div>
                        

     <div class="div_deg">
                            <label for="">Action Url</label>
                            <input type="text" name="action_url">
                        </div>
                       <div class="div_deg">
                            <label for="">End Line</label>
                            <input type="text" name="endline">
                        </div>

                      

                        <div class="div_deg">
                            <input class="btn btn-primary" type="submit" value="send mail">
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>



    @include('admin.footer')
</body>

</html>
