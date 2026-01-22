 
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">New Post</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
      <form class="row g-3 needs-validation" novalidate action="index.php?page=post/" method="post">
        <div class="col-md-4">
          <label for="validationCustom01" class="form-label">Title</label>
          <input type="text" class="form-control" id="validationCustom01" required name="inputType">
          <div class="valid-feedback">
            Looks good!
          </div>
        </div>
        <div class="col-md-3">
          <label for="validationCustom02" class="form-label">Classification</label>
          <select class="form-select" id="validationCustom02" required name="Class">
            <option selected disabled value="">Choose...</option>
            <option>Top</option>
            <option>Sec</option>
            <option>Unc</option>
            <option>Less</option>
          </select>
          <div class="invalid-feedback">
            Please select a valid Classification.
          </div>
        </div>
        <div class="col-md-3">
          <label for="validationCustom03" class="form-label">Author</label>
          <select class="form-select" id="validationCustom03" required name="Name">
            <option selected disabled value="">Choose...</option>
            <?php readCsaDat(); ?>
          </select>
          <div class="invalid-feedback">
            Please select a valid state.
          </div>
        </div>
        
        <div class="input-group">
          <label for="validationCustom04" class="form-label"></label>
          <textarea class="form-control" aria-label="With textarea" rows="10" style="height:100%;" id="validationCustom04" required name="PassOn"></textarea>
          <div class="invalid-feedback">
            I can not read minds please type something.
          </div>
        </div>
        
        <div class="col-12">
          <button class="btn btn-primary" type="submit">Submit form</button>
        </div>
      </form>
      </div>
      
    </div>
  </div>
</div>

<!--Validates that all fields are filed out before allwoing input form to be submittd -->
<script>
(function () {
  'use strict'
  // Fetch all the forms we want to apply custom Bootstrap validation styles to
  var forms = document.querySelectorAll('.needs-validation')
  // Loop over them and prevent submission
  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
})()
</script>

 
