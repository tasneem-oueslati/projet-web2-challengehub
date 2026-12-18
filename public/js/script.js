const select = document.getElementById("categorySelect");
const customInput = document.getElementById("customCategory");

if (select && customInput) {
    select.addEventListener("change", function () {
        if (this.value === "Autre") {
            customInput.style.display = "block";
            customInput.required = true;
        } else {
            customInput.style.display = "none";
            customInput.required = false;
        }
    });
}

function toggleOtherCategory() {
    var select = document.getElementById("categorySelect");
    var otherDiv = document.getElementById("otherCategoryDiv");
    var otherInput = document.querySelector("input[name='other_category']");
    if (!select || !otherDiv || !otherInput) return;

    if (select.value === "Autre") {
        otherDiv.style.display = "block";
        otherInput.required = true;
    } else {
        otherDiv.style.display = "none";
        otherInput.required = false;
    }
}
