function getCloneFormData() {
    const sections = document.querySelectorAll('.form-section');
    const data = [];
    sections.forEach((section, index) => {
        const projectNameInput = section.querySelector(`input[name="projects[${index}][name]"]`);
        const projectname = projectNameInput ? projectNameInput.value : '';
        const objective = section.querySelector('input[name="objective[]"]').value;
        const categoryInput = section.querySelector('input[name^="category"]:checked');
        const category = categoryInput ? categoryInput.value : null;
        const reduction = section.querySelector('input[name="reduction[]"]').value;
        const currency = section.querySelector('select[name="currency[]"]').value;
        const costsaving = section.querySelector('input[name="costsaving[]"]').value;
        const projectInput = section.querySelector('input[name^="project"]:checked');
        const project = projectInput ? projectInput.value : null;
        const fromDate = section.querySelector(".from-date").value;
        const toDate = section.querySelector(".to-date").value;

        const checkedCheckboxes = section.querySelectorAll('input[type="checkbox"]:checked');
        const proactives = Array.from(checkedCheckboxes).map(cb => cb.value);

        const projectdetail = section.querySelector('textarea[name="projectdetail[]"]').value;
        const economic = section.querySelector('input[name="economic[]"]').value;
        const environmental = section.querySelector('input[name="environmental[]"]').value;
        const occupational = section.querySelector('input[name="occupational[]"]').value;

        const fileInput = section.querySelector('input[type="file"]');
        const uploadedFiles = fileInput && fileInput.files.length
            ? Array.from(fileInput.files).map(file => file.name)
            : [];

        data.push({ projectname, objective, category, reduction, currency, costsaving, project, fromDate, toDate, proactives, projectdetail, economic, environmental, occupational, uploadedFiles });
    });

    console.log(data);
}

getBtn.addEventListener("click", (event) => {
    event.preventDefault();
    getCloneFormData();

});
function getFormDataAsJSON(form) {
    const formData = new FormData(form);
    const jsonData = {};

    // 1. get inputs from FormData
    formData.forEach((value, key) => {
        if (jsonData.hasOwnProperty(key)) {
            if (!Array.isArray(jsonData[key])) {
                jsonData[key] = [jsonData[key]];
            }
            jsonData[key].push(value);
        } else {
            jsonData[key] = value;
        }
    });

    // 2.get disabled inputs
    form.querySelectorAll('input:disabled, select:disabled, textarea:disabled').forEach((el) => {
        if (el.name) {
            jsonData[el.name] = el.value;
        }
    });

    // 3. Include unchecked checkboxes
    form.querySelectorAll('input[type="checkbox"]').forEach((checkbox) => {
        if (!jsonData.hasOwnProperty(checkbox.name)) {
            jsonData[checkbox.name] = false;
        }
    });

    // 4. Include unselected radio groups
    const radioGroups = new Set();
    form.querySelectorAll('input[type="radio"]').forEach((radio) => {
        radioGroups.add(radio.name);
    });
    radioGroups.forEach((name) => {
        if (!formData.has(name)) {
            jsonData[name] = null;
        }
    });

    // 5. get file names (not actual files)
    form.querySelectorAll('input[type="file"]').forEach((fileInput) => {
        const files = fileInput.files;
        if (files.length === 1) {
            jsonData[fileInput.name] = files[0].name;
        } else if (files.length > 1) {
            jsonData[fileInput.name] = Array.from(files).map(f => f.name);
        } else {
            jsonData[fileInput.name] = null;
        }
    });
    const jsonString = JSON.stringify(jsonData);
    const review = JSON.parse(jsonString);
    console.log(jsonData);

    return jsonData;

}