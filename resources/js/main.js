

window.addEventListener('DOMContentLoaded', event => {

    // Toggle the side navigation
    const sidebarToggle = document.body.querySelector('#sidebarToggle');
    if (sidebarToggle) {
        // Uncomment Below to persist sidebar toggle between refreshes
        // if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
        //     document.body.classList.toggle('sb-sidenav-toggled');
        // }
        sidebarToggle.addEventListener('click', event => {
            event.preventDefault();
            document.body.classList.toggle('sb-sidenav-toggled');
            localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
        });
    }

});

window.addEventListener('DOMContentLoaded', event => {

    // Toggle the side navigation
    const sidebarToggle = document.body.querySelector('#closeSidebar');
    if (sidebarToggle) {
        // Uncomment Below to persist sidebar toggle between refreshes
        // if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
        //     document.body.classList.toggle('sb-sidenav-toggled');
        // }
        sidebarToggle.addEventListener('click', event => {
            event.preventDefault();
            document.body.classList.toggle('sb-sidenav-toggled');
            localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
        });
    }

});

<!-- new -->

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
        return `
          ${base}
          <small class="text-muted">Text Box</small>
          ${required}
        `;
      }
    
      if (type === 'number') {
        return `
          ${base}
          <small class="text-muted">Number Field</small>
          ${required}
        `;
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

 
    function renderOptionInput() {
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


function switchToEdit() {
  document.getElementById("viewMode").style.display = "none";
  document.getElementById("editMode").style.display = "flex";
  document.getElementById("titleInput").focus();
}
 
function cancelEdit() {
  document.getElementById("editMode").style.display = "none";
  document.getElementById("viewMode").style.display = "flex";
}
 
function saveTitle() {
  const newValue = document.getElementById("titleInput").value;
  document.getElementById("titleText").textContent = newValue;
  cancelEdit();
}


