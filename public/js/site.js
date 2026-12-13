'use strict';

//Focus the summary when validation errors are present.
const errorSummary = document.getElementById('error-summary');

if(errorSummary) {
    errorSummary.focus();
}

// Count the description on page load and whenever it changes.
const descriptionInput = document.getElementById('short-description');
const descriptionHelp = document.getElementById('description-help');

if (descriptionInput && descriptionHelp) {
    const updateDescriptionCount = () => {
        const used = descriptionInput.value.length;
        const limit = descriptionInput.maxLength;

        descriptionHelp.textContent = 
             `${used} of ${limit} characters used. `;
    };

    updateDescriptionCount();
    descriptionInput.addEventListener('input', updateDescriptionCount);
}

// Submit all current filters when the sort order changes.
const projectSort = document.getElementById('project-sort');

if (projectSort && projectSort.form) {
    projectSort.addEventListener('change', () => {
        projectSort.form.requestSubmit();
    });
}