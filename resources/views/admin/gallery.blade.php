<!DOCTYPE html>
<html>

<head>

    @include('admin.css')

</head>

<body>
    @include('admin.header')
    @include('admin.sidebar')




    <div class="page-content">
        <div class="page-header">
            <div class="container-fluid">
                <h1 class="text-center text-light">
                    Gallery
                </h1>

                <div class="row">

                    @foreach ($data as $data)
                        <div class="col-md-4">
                            <div > <img style="height: 300px; width:400px; margin-left:10px;"
                                    src="/gallery/{{ $data->image }}" alt="">
                            </div>
                            <div class="mt-3 mb-3 text-center"> <a onclick="return confirm('Are you sure you want to delete');"
                                    href="{{ url('delete_gallery', $data->id) }}" class="btn btn-danger"> Delete</a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="container mt-5 align-center justify-content-center d-flex">


                    <form action="{{ url('upload_gallery') }}" method="POST" enctype="multipart/form-data">

                        @csrf

                        <label for="">Upload Image</label>
                        <input type="file" name="file">

                        <input type="submit" value="Upload" class="btn btn-primary">
                    </form>

                </div>

            </div>
        </div>

    </div>


    @include('admin.footer')
</body>

</html>
