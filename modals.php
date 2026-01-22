<!-- POST Modal -->

<div class="modal fade" id="post_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
            Please select a Classification.
          </div>
        </div>
        <div class="col-md-3">
          <label for="validationCustom03" class="form-label">Author</label>
          <select class="form-select" id="validationCustom03" required name="Name">
            <option selected disabled value="">Choose...</option>
            <?php readCsaDat(); ?>
          </select>
          <div class="invalid-feedback">
            Please select a CSA.
          </div>
        </div>
        
        <div class="input-group">
          <label for="validationCustom04" class="form-label"></label>
          <textarea class="form-control" aria-label="With textarea" rows="10" style="height:100%;" id="validationCustom04" required name="PassOn"></textarea>
          <div class="invalid-feedback">
            <figure class="text-end">
              <blockquote class="blockquote">
                <p>I can not read minds Please enter some text.</p>
              </blockquote>
            </figure>
          </div>
        </div>
        
        <div class="col-12">
          <button class="btn btn-primary" type="submit">POST</button>
        </div>
      </form>
      </div>
    </div>
  </div>
</div>

<!-- COMMENT Modal -->
<div class="modal fade" id="comment_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Comment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

      <form class="row g-3 needs-validation" novalidate action="index.php?page=post/" method="post">
        <div class="col-md-3">
          <label for="validationCustom03" class="form-label">Author</label>
          <select class="form-select" id="validationCustom03" required name="Name">
            <option selected disabled value="">Choose...</option>
            <?php readCsaDat(); ?>
          </select>
          <div class="invalid-feedback">
            Please select a CSA.
          </div>
        </div>
        
        <div class="input-group">
          <label for="validationCustom04" class="form-label"></label>
          <textarea class="form-control" aria-label="With textarea" rows="10" style="height:100%;" id="validationCustom04" required name="PassOn"></textarea>
          <div class="invalid-feedback">
            <figure class="text-end">
              <blockquote class="blockquote">
                <p>I can not read minds Please enter some text.</p>
              </blockquote>
            </figure>
          </div>
        </div>
        
        <div class="col-12">
          <button class="btn btn-primary" type="submit">COMMENT</button>
           <input type="hidden" name="commentId" />
        </div>
      </form>
      </div>
    </div>
  </div>
</div>

<!-- EDIT POST Modal  -->
<div class="modal fade" id="edit_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Edit</h5>
        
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
          <label for="validationCustom03" class="form-label">Author</label>
          <select class="form-select" id="validationCustom03" required name="Name">
            <option selected disabled value="">Choose...</option>
            <?php readCsaDat(); ?>
          </select>
          <div class="invalid-feedback">
            Please select a CSA.
          </div>
        </div>
        
        <div class="input-group">
          <label for="validationCustom04" class="form-label"></label>
          <textarea class="form-control" aria-label="With textarea" rows="10" style="height:100%;" id="validationCustom04" required name="PassOn"></textarea>
          <div class="invalid-feedback">
            <figure class="text-end">
              <blockquote class="blockquote">
                <p>I can not read minds Please enter some text.</p>
              </blockquote>
            </figure>
          </div>
        </div>
        
        <div class="col-12">
          <button class="btn btn-primary" type="submit">EDIT</button>
          <input type="hidden" name="editId" />
        </div>
      </form>
      </div>
    </div>
  </div>
</div>

<!-- EDIT COMMENT Modal  -->
<div class="modal fade" id="edit_comment_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Edit Comment</h5>
        
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

      <form class="row g-3 needs-validation" novalidate action="index.php?page=post/" method="post">

        <div class="col-md-3">
          <label for="validationCustom03" class="form-label">Author</label>
          <select class="form-select" id="validationCustom03" required name="Name">
            <option selected disabled value="">Choose...</option>
            <?php readCsaDat(); ?>
          </select>
          <div class="invalid-feedback">
            Please select a CSA.
          </div>
        </div>
        
        <div class="input-group">
          <label for="validationCustom04" class="form-label"></label>
          <textarea class="form-control" aria-label="With textarea" rows="10" style="height:100%;" id="validationCustom04" required name="PassOn"></textarea>
          <div class="invalid-feedback">
            <figure class="text-end">
              <blockquote class="blockquote">
                <p>I can not read minds Please enter some text.</p>
              </blockquote>
            </figure>
          </div>
        </div>
        
        <div class="col-12">
          <button class="btn btn-primary" type="submit">EDIT</button>
          <input type="hidden" name="commenteditId" />
        </div>
      </form>
      </div>
    </div>
  </div>
</div>

<!-- DELETE MODAL -->
<div class="modal fade" tabindex="-1" id="delete_modal" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you would like to delete this Post and all commentary??</p>
        <p>This can not be undone and is persistent.</p>
      </div>
      <div class="modal-footer">
       <form action="index.php?page=post/" method="post">
          <button class="btn btn-danger" type="submit">DELETE</button>
          <input type="hidden" name="deleteId" />
        </div>
      </form>
    </div>
  </div>
</div> 

<!-- Status Modal -->

<div class="modal fade" id="status_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="raid-title">Update Raid# Status</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="row needs-validation" novalidate action="index.php?page=prep/" method="post">
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="rcv" name="rcv">
            <label class="form-check-label" for="flexSwitchCheckDefault">Receving</label>
          </div>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="userP" name="userP">
            <label class="form-check-label" for="flexSwitchCheckDefault">User Prep</label>
          </div>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="fileP" name="fileP">
            <label class="form-check-label" for="flexSwitchCheckDefault">File Prep</label>
          </div>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="mmlP" name="mmlP">
            <label class="form-check-label" for="flexSwitchCheckDefault">MML</label>
          </div>
            <div>
              <label for="validationCustom05" class="form-label"></label>
              <select class="form-select" id="Name" name="Name" required>
                <option selected disabled value="">Choose...CSA</option>
                <?php readCsaDat(); ?>
              </select>
              <div class="invalid-feedback">
                Please select a CSA.
              </div>
            </div>
          </div>
            <div class="modal-footer">
              <button class="btn btn-secondary" type="submit">Update</button>
              <input type="hidden" name="editId" />
            </div>
            </form>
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


var editModal = document.getElementById('edit_modal')
editModal.addEventListener('show.bs.modal', function (event) {
  // Button that triggered the modal
  var button = event.relatedTarget
  // Extract info from data-bs-* attributes
  var inputId = button.getAttribute('data-bs-getId')
  var textBlock = button.getAttribute('data-bs-getText')
  var textTitle = button.getAttribute('data-bs-getTitle')
  // Update the modal's content.
  var modalTitle = editModal.querySelector('.modal-title')
  var modalBodyText = editModal.querySelector('.modal-body textarea')
  //modalBodyText = modalBodyText.replace('"','')
  var modalBodyinput = editModal.querySelector('.modal-body input')
  var modalBodycol12input = editModal.querySelector('.col-12 input')
  
  modalTitle.textContent = 'EDIT Post:  ' + textTitle
  modalBodyText.value = textBlock
  modalBodyinput.value = textTitle
  modalBodycol12input.value = inputId
})

var editCommentModal = document.getElementById('edit_comment_modal')
editCommentModal.addEventListener('show.bs.modal', function (event) {
  // Button that triggered the modal
  var button = event.relatedTarget
  // Extract info from data-bs-* attributes
  var inputId = button.getAttribute('data-bs-getId')
  var textBlock = button.getAttribute('data-bs-getText')
  var textTitle = button.getAttribute('data-bs-getTitle')
  // Update the modal's content.
  var modalTitle = editCommentModal.querySelector('.modal-title')
  var modalBodyText = editCommentModal.querySelector('.modal-body textarea')
  //modalBodyText = modalBodyText.replace('"','')
  var modalBodyinput = editCommentModal.querySelector('.modal-body input')
  var modalBodycol12input = editCommentModal.querySelector('.col-12 input')
  
  modalTitle.textContent = 'EDIT Comment:  ' + inputId
  modalBodyText.value = textBlock
  modalBodycol12input.value = inputId
})

var commentModal = document.getElementById('comment_modal')
commentModal.addEventListener('show.bs.modal', function (event) {
  // Button that triggered the modal
  var button = event.relatedTarget
  // Extract info from data-bs-* attributes
  var inputId = button.getAttribute('data-bs-getId')
  var textBlock = button.getAttribute('data-bs-getText')
  var textTitle = button.getAttribute('data-bs-getTitle')
  // Update the modal's content.
  var modalTitle = commentModal.querySelector('.modal-title')
  var modalBodyText = commentModal.querySelector('.modal-body textarea')
  //modalBodyText = modalBodyText.replace('"','')
  var modalBodyinput = commentModal.querySelector('.modal-body input')
  var modalBodycol12input = commentModal.querySelector('.col-12 input')
  
  modalTitle.textContent = 'Comment on Post: ' + textTitle
  modalBodyText.value = textBlock
  modalBodyinput.value = textTitle
  modalBodycol12input.value = inputId
})

var deleteModal = document.getElementById('delete_modal')
deleteModal.addEventListener('show.bs.modal', function (event) {
  // Button that triggered the modal
  var button = event.relatedTarget
  // Extract info from data-bs-* attributes
  var inputId = button.getAttribute('data-bs-getId')
  var textTitle = button.getAttribute('data-bs-getTitle')
  // Update the modal's content.
  var modalTitle = deleteModal.querySelector('.modal-title')
  var modalBodycol12input = deleteModal.querySelector('.modal-content input')
  
  modalTitle.textContent = 'Delete Post ' + inputId
  modalBodycol12input.value = inputId
})

var editStatusModal = document.getElementById('status_modal')
editStatusModal.addEventListener('show.bs.modal', function (event) {
  // Button that triggered the modal
  var button = event.relatedTarget
  // Extract info from data-bs-* attributes
  var inputId = button.getAttribute('data-bs-editId')
  var raidNum = button.getAttribute('data-bs-raid')
  // Update the modal's content.
  var modalTitle = editStatusModal.querySelector('.modal-title')
  var modalFooterinput = editStatusModal.querySelector('.modal-footer input')
  
  modalTitle.textContent = 'Update Notice For Raid:  ' + raidNum
  modalFooterinput.value = inputId
})

</script>
