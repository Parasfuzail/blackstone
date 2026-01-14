@extends('admin/layouts.master') 
@section('content') 
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert" id="alertSuccess">
    <div class="alert-body">
        {{ session('success') }}
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<div class="row">
    <div class="d-flex gap-4 items-start col-12">
        <div class="global-sidebar position-relative">
            <div class="card global-shadow p-0 w-300">
                <p class="fs-18 mb-0 d-flex align-items-center bg-transparent titlebrown p-3 border-bottom">
                    <span>
                        <img src="{{asset('resources/images/globe.svg')}}" alt="Global Settings" width="24px" height="24px">
                    </span>
                    <span class="mt-0 ms-2 fw-600">Global Settings</span>
                </p>
                @include('admin.layouts.settings-nav')
            </div>
        </div>
        <div class="w-100">
            <div class="card global-shadow p-4 w-100">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="mb-0 fw-600">Questionnaire</h5>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-primary px-3 py-2 fw-bold border-0" id="addLocationBtn" data-bs-toggle="modal" data-bs-target="#AddQuestionnaireModal">Add Questionnaire</button>
                        <input type="search" class="form-control" placeholder="Search by question name" id="customSearchBox" style="width: 200px;" />
                    </div>
                </div>
                <table class="isplay w-100" id="company-settings-table">
                    <thead>
                        <tr>
                            <th scope="col" class="w-100">Add Questionnaire Name</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                         @foreach($questionnaires as $questionnaire )
                        <tr>
                            <td>{{ $questionnaire->questionnaire_name }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <button class="btn btn-success btn_32 edit-question" data-bs-toggle="modal" data-id="{{ $questionnaire->id }}"  data-questionnaire-name="{{ $questionnaire->questionnaire_name }}" data-bs-target="#questionModal">
                                        <img src="{{asset('resources/images/pencil-white.svg')}}" alt="">
                                    </button>
                                    <button class="btn btn-danger btn_32 delete-btn" data-bs-toggle="modal" data-id="{{ $questionnaire->id }}" data-bs-target="#deleteItemsModal">
                                        <img src="{{asset('resources/images/trash-white.svg')}}" alt="">
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Items Modal -->
<div class="modal fade" id="AddQuestionnaireModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Add Questionnaire</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('add.questionnaire') }}" method="post">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="companyName">Name</label>
                        <input type="text" class="form-control mt-1" id="companyName" name="questionnaire_name" placeholder="Enter Questionnaire">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add</button>
                    </div> 
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Items Modal -->
<!-- nn -->
 
<div class="modal fade" id="questionModal" tabindex="-1" aria-labelledby="questionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable"> <!-- modal-xl for wider layout -->
    <div class="modal-content">
      <div class="modal-header">
        <div>
            <!-- EDIT MODE -->
            <div id="editMode" class="d-flex align-items-center" style="display:none; width: 100%; max-width: 500px;">
              <input type="text" id="titleInput" name="questionnaire_title" class="form-control form-control-sm me-2 edit-input">
              <button class="btn btn-sm btn-dark me-1" onClick="saveTitle2()">
                <i class="bi bi-save"></i>
              </button>
              <div id="messageArea" class="alert d-none" role="alert" style="font-size:10px;white-space: nowrap;"></div>
              <!--<button class="btn btn-sm btn-danger" onclick="cancelEdit()">-->
              <!--  <i class="bi bi-x-lg"></i>-->
              <!--</button>-->
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
 
      <div class="modal-body">
        <!-- Your Existing Section Here -->
        <div class="card  w-100 ">
            <div class="row">
              <!-- Sidebar -->
              <div class="col-md-3 mt-3" >
                <div class=" p-3 rounded" style="background-color: #C49D59" >
                  <p class="fw-small" style="color:white">Question Elements (Drag from the right to add an element)</p>
                  <div draggable="true" ondragstart="onDragStart(event, 'text')" class="btn btn-warning w-100 mb-2 d-flex align-items-center" style="background-color: #36405c; border:none; color:white;">
                    <img src="{{asset('resources/images/text.svg')}}"  alt="Number" width="28" height="22" class="me-2 ms-0" />Text Box
                  </div>
                  <div draggable="true" ondragstart="onDragStart(event, 'number')" class="btn btn-secondary w-100 mb-2 d-flex align-items-center " style="background-color: #36405c; border:none; color:white;">
                    <img src="{{asset('resources/images/number.svg')}}"  alt="Number" width="28" height="22" class="me-2 ms-0" /> Number
                  </div>
                  <div draggable="true" ondragstart="onDragStart(event, 'dropdown')" class="btn btn-info text-white w-100 d-flex align-items-center" style="background-color: #36405c; border:none; color:white;">
                   <img src="{{asset('resources/images/dropdown.svg')}}" alt="Number" width="28" height="22" class="me-2 ms-0" /> Dropdown
                  </div>
                </div>
              </div>
 
              <!-- Drop Area -->
              <div class="col-md-9 mt-3">
                <div id="dropZone" class="drop-zone" ondragover="onDragOver(event)" ondrop="onDrop(event)" ondragleave="onDragLeave(event)">
                  <p class="text-muted mb-0">Drag an element here to add a question</p>
                     <!-- Questions will be loaded here dynamically -->
                        <div id="questionsContainer"></div>

                    <input type="hidden" id="questionnaire_id" name="questionnaire_id">
                </div>
              </div>
            </div>
        </div>
        <!-- End of Section -->
      </div>
 
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button onclick="saveQuestions()" class="btn btn-primary">Save Changes</button>
      </div>
    </div>
  </div>
</div>
<!-- Delete Items Modal -->
<div class="modal fade" id="deleteItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Questionnaire</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <form id="deleteForm"  method="post">
                     @csrf
                    <div class="d-flex justify-content-center align-items-center">
                        <img src="{{asset('resources/images/delete-items.svg')}}" alt="delete-location" class="img-fluid mb-3">
                    </div>
                    <div class="">
                        <h5 class="mb-1 fw-600">Are you sure</h5>
                        <p class="mb-0"> You want to delete this questionnaire?
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        const table = $('#company-settings-table').DataTable({
            dom: 't<"bottom"ip><"clear">',
            language: {
                search: "",
                searchPlaceholder: "Search items..."
            },
            autoWidth: false,
            columnDefs: [
                { targets: '_all', className: 'text-nowrap' }
            ]
        });
        $('#customSearchBox').on('keyup', function () {
            table.search(this.value).draw();
        });
    });
</script>
<script>
    $(document).ready(function () {
        var table = $('#add_itm').DataTable({
            searching: false,
            columnDefs: [{
                orderable: false,
                className: 'select-checkbox',
                targets: 0
            }],
            order: [[1, 'asc']]
        });
        $('#select-all').on('click', function () {
            var rows = table.rows({ 'search': 'applied' }).nodes();
            $('input.row-checkbox', rows).prop('checked', this.checked);
        });
        $('#example tbody').on('change', 'input.row-checkbox', function () {
            if (!this.checked) {
                $('#select-all').prop('checked', false);
            } else {
                var allChecked = $('.row-checkbox:checked').length === $('.row-checkbox').length;
                $('#select-all').prop('checked', allChecked);
            }
        });
        $('#customSearchBox').on('keyup', function () {
            table.search(this.value).draw();
        });
    });
</script>
<script>
    $(document).ready(function () {
        const table = $('#AssemblyItemsList').DataTable({
            dom: 't<"bottom"ip><"clear">',
            language: {
                search: "",
                searchPlaceholder: "Search items..."
            },
            autoWidth: false,
            columnDefs: [
                { targets: '_all', className: 'text-nowrap' }
            ]
        });

        const filterRow = $('.datatable-custom-filters');
        filterRow.prepend(`
            <select class="form-select me-2" id="categoryDropdown" style="width: 170px;">
            <option value="">Category</option>
            <option value="Replaced category">Replaced category</option>
            <option value="Deepa Category">Deepa Category</option>
            <option value="Navya">Navya</option>
            <option value="Jio">Jio</option>
            <option value="Tap">Tap</option>
            </select>
            <select class="form-select me-2" id="subCategoryDropdown" style="width: 180px;">
            <option value="">Sub Category</option>
            <option value="tap">tap</option>
            <option value="Replaced sub cate">Replaced sub cate</option>
            <option value="New sub cate">New sub cate</option>
            <option value="Sub category 3june">Sub category 3june</option>
            <option value="Water Pipe">Water Pipe</option>
            </select>
        `);

        // Initialize Select2 AFTER adding the selects
        $('#categoryDropdown, #subCategoryDropdown, #statusDropdown').select2({
            minimumResultsForSearch: Infinity,
            width: 'style'
        });

        // Filtering logic
        $('#categoryDropdown').on('change', function () {
            table.column(3).search(this.value).draw();
        });
        $('#subCategoryDropdown').on('change', function () {
            table.column(4).search(this.value).draw();
        });
        $('#statusDropdown').on('change', function () {
            table.column(8).search(this.value).draw();
        });

        $('#customSearchBox').on('keyup', function () {
            table.search(this.value).draw();
        });
    });
</script>


    <script>
        function onDragStart(e, type) {
            e.dataTransfer.setData("elementType", type);
        }
        
        function onDragOver(e) {
            e.preventDefault();
            document.getElementById("dropZone").classList.add("drag-over");
        }

        function onDragLeave(e) {
            document.getElementById("dropZone").classList.remove("drag-over");
        }

        function onDrop(e) {
            e.preventDefault();
            const type = e.dataTransfer.getData("elementType");
            const dropZone = document.getElementById("dropZone");
            dropZone.classList.remove("drag-over");

            const id = `question-${Date.now()}`;
            const wrapper = document.createElement("div");
            wrapper.className = "question-box";
            wrapper.innerHTML = getQuestionHTML(type, id);
            dropZone.appendChild(wrapper);
        }

        function getQuestionHTML(type, id) {
            const base = `
          <div class="d-flex justify-content-between align-items-start">
            <input type="text" class="form-control mb-2 w-100 me-2" placeholder="Enter Question" required />
            <div class="d-flex flex-column gap-2">
              <button class="btn btn-dark btn-sm"><i class="bi bi-save"></i></button>
              <button class="btn btn-danger btn-sm" onclick="this.closest('.question-box').remove()"><i class="bi bi-x-lg"></i></button>
            </div>
          </div>
        `;

            const required = `
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="required-${id}">
            <label class="form-check-label" for="required-${id}">Required</label>
          </div>
        `;

            if (type === 'text') {
                return `${base}<small class="text-muted">Text Box</small>${required}`;
            }

            if (type === 'number') {
                return `${base}<small class="text-muted">Number Field</small>${required}`;
            }

            if (type === 'dropdown') {
                return `
    ${base}
    <small class="text-muted">Dropdown</small>
    ${required}
    <button class="btn btn-dark btn-sm mb-2" onclick="addDropdownOption(event, '${id}')">Add Option</button>
    <div class="mb-2">
      <input type="text" class="form-control" placeholder="Enter column name" />
    </div>
    <div class="dropdown-options" id="${id}-options">
      ${renderOptionInput()}
    </div>
  `;
            }

            return '';
        }

        function renderOptionInput(){
            return `
                      <div class="d-flex align-items-center gap-2 mb-2">
                        <input type="text" class="form-control" placeholder="Enter Option" required />
                        <button class="btn btn-danger btn-sm" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
                      </div>
                    `;
        }
        
        function addDropdownOption(event, id) {
            event.preventDefault();
            const container = document.getElementById(`${id}-options`);
            if (container) {
                container.insertAdjacentHTML('beforeend', renderOptionInput());
            }
        }
    </script>
    
<script>

 document.addEventListener("DOMContentLoaded", function () {
     
    // keep only the route template here
    const questionsRoute = "{{ route('questionnaire.questions', ':id') }}";
    
    const questionModal = document.getElementById('questionModal');

    questionModal.addEventListener('show.bs.modal', function (event) {
        
        let button = event.relatedTarget;
        let questionnaireId = button.getAttribute('data-id');
        let questionnaireName = button.getAttribute('data-questionnaire-name');

        document.getElementById('questionnaire_id').value = questionnaireId;
        document.getElementById('titleInput').value = questionnaireName;

        // Clear old questions
        document.getElementById('questionsContainer').innerHTML = '';

        let url = questionsRoute.replace(':id', questionnaireId);

        fetch(url)
            .then(res => res.json())
            .then(data => {
                let container = document.getElementById('questionsContainer');
                if (data.length === 0) {
                    container.innerHTML = `<p class="text-muted">No questions yet. Drag an element to start.</p>`;
                    return;
                }

                data.forEach(q => {
                    let optionsHtml = '';
                    if (q.type === 'dropdown') {
                        q.options.forEach(opt => {
                            optionsHtml += `
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <input type="text" class="form-control" value="${opt.value}" required />
                                    <button class="btn btn-danger btn-sm" onclick="this.parentElement.remove()">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>`;
                        });
                    }

                    let questionHtml = `
                        <div class="question-box" data-id="${q.id}" data-type="${q.type}">
                            <div class="d-flex justify-content-between align-items-start">
                                <input type="text" class="form-control mb-2 w-100 me-2" value="${q.text}" required />
                                <div class="d-flex flex-column gap-2">
                                    <button class="btn btn-dark btn-sm"><i class="bi bi-save"></i></button>
                                    <button class="btn btn-danger btn-sm remove-question-existing" 
                                        data-url="${"{{ route('delete.question', ':id') }}".replace(':id', q.id)}">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" ${q.required ? 'checked' : ''}>
                                <label class="form-check-label">Required</label>
                            </div>

                            ${q.type === 'text' ? `<small class="text-muted">Text Box</small>` : ''}
                            ${q.type === 'number' ? `<small class="text-muted">Number Field</small>` : ''}
                            ${q.type === 'dropdown' ? `
                                <small class="text-muted">Dropdown</small>
                                <button class="btn btn-dark btn-sm mb-2" onclick="addDropdownOption(event, '${q.id}')">Add Option</button>
                                <div class="dropdown-options" id="${q.id}-options">${optionsHtml}</div>
                            ` : ''}
                        </div>`;
                    
                    container.insertAdjacentHTML('beforeend', questionHtml);
                });
            }).catch(err => console.error(err));
    });
});
</script>




    <script>
        document.getElementById('openQuestionModalBtn').addEventListener('click', function () {
            const input = document.getElementById('companyName');
            const name = input.value.trim();
        
            if (!name) {
                alert('Please enter a questionnaire name.');
                input.focus();
                return;
            }
        
            // Optionally do something with the name (like store it temporarily)
            console.log('Questionnaire Name:', name);
        
            // Close current modal
            const currentModal = bootstrap.Modal.getInstance(document.getElementById('AddQuestionnaireModal'));
            currentModal.hide();
        
            // Open next modal after a short delay to avoid Bootstrap conflict
            setTimeout(() => {
                const nextModal = new bootstrap.Modal(document.getElementById('questionModal'));
                nextModal.show();
            }, 300); // slight delay for smoother transition
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll(".delete-btn").forEach(button => {
                button.addEventListener("click", function () {
                    let id = this.getAttribute("data-id");
                    let form = document.getElementById("deleteForm");
                    form.setAttribute("action", `{{ route('delete.questionnaire', ':id') }}`.replace(':id', id));
                });
            });
        });
    </script>
    
    
<script>
function saveQuestions() {
       
    const questionnaireId = document.getElementById("questionnaire_id").value;
    const questions = [];
    
    document.querySelectorAll('.question-box').forEach((box, index) => {
        const type = box.querySelector("small.text-muted")?.innerText.trim().toLowerCase();
        const questionText = box.querySelector("input[placeholder='Enter Question']").value;
        const required = box.querySelector("input[type=checkbox]")?.checked || false;

        let options = [];
        if (type === 'dropdown') {
            box.querySelectorAll('.dropdown-options input').forEach(opt => {
                if (opt.value.trim() !== "") {
                    options.push(opt.value.trim());
                }
            });
        }
        
        questions.push({
            type: type,
            question: questionText,
            required: required,
            options: options
        });
    });

    // send to backend with AJAX
    fetch("{{ route('questions.save') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
         body: JSON.stringify({ 
            questionnaire_id: questionnaireId,
            questions: questions 
        })
    })
    .then(res => res.json())
    .then(data => {
        alert("Questions saved!");
        console.log(data);
    })
    .catch(err => console.error(err));
}


function saveTitle2() {
    const questionnaireId = document.getElementById("questionnaire_id").value;
    const questionnaireTitle = document.getElementById("titleInput").value;

    const url = "{{ route('update.questionnaire', ':id') }}".replace(':id', questionnaireId);

    $.ajax({
        url: url,
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            questionnaire_name: questionnaireTitle
        },
        success: function (response) {
            // update the visible title
            // const titleText = document.getElementById("titleText");
            // if (titleText) titleText.textContent = questionnaireTitle;

            // cancelEdit();

            // show success message
            const messageArea = document.getElementById("messageArea");
            messageArea.className = "alert alert-success";
            messageArea.textContent = response.message || "Updated!";
            messageArea.classList.remove("d-none");

            // auto-hide after 3s
            setTimeout(() => messageArea.classList.add("d-none"), 3000);
        },
        error: function (xhr) {
            console.error("Error updating title:", xhr.responseText);

            const messageArea = document.getElementById("messageArea");
            messageArea.className = "alert alert-danger";
            messageArea.textContent = "Failed to update questionnaire title.";
            messageArea.classList.remove("d-none");

            // auto-hide after 5s
            setTimeout(() => messageArea.classList.add("d-none"), 5000);
        }
    });
}


</script>
@endsection