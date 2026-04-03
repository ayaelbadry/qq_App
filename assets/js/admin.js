
function openModal() {
    document.getElementById('categoryModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('categoryModal').style.display = 'none';

    // reset form fields
    document.getElementById('newCategoryName').value = "";
    document.getElementById('categoryMsg').style.display = 'none';

    // reset category select to default (Select Category)
    // if you want to keep the last selected category instead of resetting to default, you can comment out the next line
    categorySelect.selectedIndex = 0;

    // hide dynamic fields since no category is selected
    toggleFields('');
}

const categorySelect = document.getElementById('categorySelect');
const acFields = document.getElementById('acFields');
const filterFields = document.getElementById('filterFields');
const productType = document.getElementById('productType');

function toggleFields(type) {
    productType.value = type || '';
    acFields.style.display = (type === 'ac') ? 'block' : 'none';
    filterFields.style.display = (type === 'water_filter') ? 'block' : 'none';
}

categorySelect.addEventListener('change', function () {
    let selected = this.options[this.selectedIndex];
    let type = selected.getAttribute('data-type');
    toggleFields(type);
});

function storeCategory(event) {
    const saveBtn = event.target;
    let name = document.getElementById('newCategoryName').value;
    let type = document.getElementById('newCategoryType').value;
    let msgElement = document.getElementById('categoryMsg');

    if (!name) {
        msgElement.innerText = "Please enter a category name";
        msgElement.style.display = 'block';
        return;
    }

    saveBtn.disabled = true;
    saveBtn.innerText = "Saving...";
    msgElement.style.display = 'none'; // hide error message on new attempt

    fetch("/cool-air-native/admin/categories/store", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json"
        },
        body: JSON.stringify({ name: name, type: type })
    })
        .then(response => {
            // convert response to JSON and also keep track of the HTTP status code
            return response.json().then(data => ({ status: response.ok, body: data }));
        })
        .then(res => {
            if (!res.status) {
                // if the response status is not OK, we consider it an error and show the message from the response body
                throw new Error(res.body.message || "This category already exists!");
            }

            // in success case, we add the new category to the select dropdown and select it, 
            // then toggle the fields based on its type
            let data = res.body;
            let option = new Option(data.name, data.id);
            option.setAttribute('data-type', data.type);
            categorySelect.add(option);
            categorySelect.value = data.id;

            toggleFields(data.type);
            closeModal(); // if the category is created successfully, we close the modal
        })
        .catch(err => {
            // failure case, we show the error message inside the modal without closing it,
            //  so the user can see what went wrong and try again
            // iside modal we display the message to user 
            msgElement.innerText = err.message;
            msgElement.style.display = 'block';
            msgElement.style.color = 'red';
        })
        .finally(() => {
            saveBtn.disabled = false;
            saveBtn.innerText = "Save";
        });
}
// open modal with full description text when clicking on the description cell
function showFullDesc(text) {
    document.getElementById('modalBody').innerText = text;
    document.getElementById('customModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('customModal').style.display = 'none';
}

// قفل المودال لو ضغط بره الصندوق الأبيض
window.onclick = function (event) {
    let modal = document.getElementById('customModal');
    if (event.target == modal) {
        modal.style.display = "none";
    }
}