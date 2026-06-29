<style>
    .modalEdit{
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-40%,-60%);
        display: none;
    }
   .opacity{
        width: 100%;
        height: 100vh;
        background-color: rgba(0, 0, 0, 0.262);
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%,-50%);
        cursor: pointer;
        display: none;
    }
</style>

<div  class="container-fluid mt-5 mx-auto position-relative">
    <div  class="card shadow">

        <!-- Header -->
        <div style="background-color: #334155; " class="card-header text-white d-flex justify-content-between">
            <h4>📚 View All Courses</h4>
        </div>

        <!-- Table -->
        <div class="card-body table-responsive ">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Type</th>
                        <th>Terms</th>
                        <th>Course_Time</th>
                        <th>Price ($)</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="display-course">
                    <!-- Example Row -->




                </tbody>
            </table>
        </div>

    </div>
    
</div>

<div class="opacity"></div>
<!-- edit modal -->

<div class=" modalEdit mt-4">
    <div class="card shadow">
        <div style="background-color: #334155;" class="card-header  text-white">
            <h4>Update Data</h4>
        </div>

        <div class="card-body">
            <form action="#"  enctype="multipart/form-data">

                <div class="row">
                     <input type="hidden" name="id" id="id" class="form-control"  required>
                    <!-- Course Name -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Course Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter course name" required>
                    </div>

                    <!-- Type -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Type</label>
                         <input type="text" name="type" id="type" class="form-control" placeholder="Enter course type" required>
                    </div>

                    <!-- Terms -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Terms</label>
                         <input type="text" name="terms" id="terms" class="form-control" placeholder="Enter course name" required>
                    </div>

                    <!-- Course Time -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Course Time</label>
                        <input type="text" name="course_time" id="course_time" class="form-control" placeholder="e.g. Mon-Fri 9AM-11AM">
                    </div>

                    <!-- Price -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price ($)</label>
                        <input type="number" name="price" id="price" class="form-control" placeholder="Enter price">
                    </div>

                    <!-- Image -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Course Image</label>
                        <input type="file" name="image" id="image" class="form-control">
                    </div>

                    <!-- Description -->
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="description" rows="4" class="form-control" placeholder="Enter course description"></textarea>
                    </div>
                </div>

                <!-- Button -->
                <div class="text-end">
                    <button type="button" id="btn-update" class="btn btn-success">Update</button>
                    <button type="reset" id="btn-cancel" class="btn btn-secondary">Cancel</button>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- delete modal -->
 <div class="modalDelete mt-4" style="  position:absolute; top:40%; left:55%; transform:translate(-50%,-50%); z-index:999; display: none;">
    <div class="card shadow" style="width:350px;">
        <div class="card-header bg-danger text-white">
            <h5>⚠️ Confirm Delete</h5>
        </div>
        <div class="card-body text-center">
            <p>Are you sure you want to delete this course?</p>
            <input type="hidden" id="delete_id">

            <div class="d-flex justify-content-between mt-4">
                <button class="btn btn-danger" id="confirm-delete">Yes, Delete</button>
                <button class="btn btn-secondary" id="cancel-delete">Cancel</button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    $(document).ready(function() {

        function LoadData() {
          

            $.ajax({
                url: 'course_action.php',
                method: 'POST',
                dataType: 'json',
                data: {
                    action: 'view'
                },
                success: function(res) {
                    if (res.status === 'success') {
                        DisplayItems(res.data)
                    }
                }
            })
        }

        function DisplayItems(getitem) {
            let show = ``;
            getitem.forEach((item) => {
                show += ` <tr>
                        <td>${item.id}</td>
                        <td>
                            <img src="upload/${item.image}" width="70" height="50" style="object-fit: cover;">
                        </td>
                        <td>${item.name}</td>
                        <td>${item.description}</td>
                        <td>${item.type}</td>
                        <td>${item.terms}</td>
                        <td>${item.time}</td>
                        <td>$${item.price}</td>
                        <td>
                            <button  class="btn btn-warning btn-sm btn-edit"
                                    data-id="${item.id}"
                                    data-name="${item.name}"
                                    data-description="${item.description}"
                                    data-type="${item.type}"
                                    data-terms="${item.terms}"
                                    data-time="${item.time}"
                                    data-price="${item.price}"
                            >Edit</button>
                            <button data-id="${item.id}"  class="btn btn-danger btn-sm btn-delete">Delete</button>
                        </td>
                    </tr>`
            });
            $("#display-course").html(show);
        }

         LoadData();

       

        $(document).on('click','.btn-edit',function(){
            let id = $(this).data('id')
            let name = $(this).data('name')
            let description = $(this).data('description')
            let type = $(this).data('type')
            let terms = $(this).data('terms')
            let time = $(this).data('time')
            let price = $(this).data('price')

            $('#id').val(id);
            $('#name').val(name);
            $('#type').val(type)
            $('#terms').val(terms)
            $('#course_time').val(time)
            $('#price').val(price)
            $('#description').val(description)
            $('#image').val('')


            $('.opacity,.modalEdit').fadeIn(200)
        })


         $(document).on('click','.opacity',function(){
            $('.opacity,.modalEdit,.modalDelete').fadeOut(200)
        })

          $(document).on('click','#btn-cancel',function(){
            $('.opacity,.modalEdit').fadeOut(200)
        })

       

        $(document).on('click','#btn-update',function(e){
            e.preventDefault()
            let formdata = new FormData();
            formdata.append('action', 'update');
            formdata.append('id' , $('#id').val());
            formdata.append('name' , $('#name').val());
            formdata.append('description' , $('#description').val());
            formdata.append('type' , $('#type').val());
            formdata.append('terms' , $('#terms').val());
            formdata.append('course_time' , $('#course_time').val());
            formdata.append('price' , $('#price').val());
            let image_file = $('#image')[0].files[0];
            if(image_file){
                formdata.append('image', image_file);
            }

            $.ajax({
                url:'course_action.php',
                method:'POST',
                dataType:'json',
                data:formdata,
                processData:false,
                contentType:false,
                success:function(res){
                    if(res.status === 'success'){
                        alert(res.message);
                        $('.opacity,.modalEdit').fadeOut(200);
                        LoadData();
                        
                    }
                },
                error:function(err){
                    console.log(err);
                }
            })
        })

         $(document).on('click','.btn-delete',function(){
             $('.opacity,.modalDelete').fadeIn(200)
             let id = $(this).data('id');

             $("#delete_id").val(id);
        })

        $(document).on('click','#cancel-delete',function(){
            $('.opacity,.modalDelete').fadeOut(200)
        })

        $(document).on('click','#confirm-delete',function(e){
            e.preventDefault();
             let getId = $("#delete_id").val();
             $.ajax({
                url:'course_action.php',
                method:'POST',
                dataType:'json',
                data:{
                    action:'delete',
                    id:getId
                },
                success:function(res){
                    if(res.status==='success'){
                        alert(res.message);
                        $('.opacity,.modalDelete').fadeOut(200);
                        LoadData();
                    }
                },
                error:function(err){
                    console.log(err);
                }
             })
        })

        
        
    })
</script>