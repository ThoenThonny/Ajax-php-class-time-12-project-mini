<div class="container mt-4">
    <div class="card shadow">
        <div style="background-color: #334155;" class="card-header  text-white">
            <h4>Add Course</h4>
        </div>

        <div class="card-body">
            <form action="#"  enctype="multipart/form-data">

                <div class="row">
                    <!-- Course Name -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Course Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter course name" required>
                    </div>

                    <!-- Type -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" id="type" class="form-select">
                            <option value="">Select type</option>
                            <option value="online">Online</option>
                            <option value="offline">Offline</option>
                        </select>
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
                    <button type="button" id="btn-save" class="btn btn-primary">Save Course</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                </div>

            </form>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
    $(document).ready(function(){
        $("#btn-save").click(function(e){
            e.preventDefault();

            let formdata = new FormData();
            formdata.append('action', 'add');
            formdata.append('name' , $('#name').val());
            formdata.append('description' , $('#description').val());
            formdata.append('type' , $('#type').val());
            formdata.append('terms' , $('#terms').val());
            formdata.append('course_time' , $('#course_time').val());
            formdata.append('price' , $('#price').val());
            formdata.append('image' , $('#image')[0].files[0]);
            $.ajax({
                url:'course_action.php',
                method:"POST",
                dataType:'json',
                data:formdata,
                processData:false,
                contentType:false,
                success:function(res){
                    if(res.status === 'success'){
                        alert(res.message);
                        $("#content").load("./pages/view_all.php");
                    }
                },
                error:function(err){
                    console.log(err);
                }
            })
        })
    })
</script>