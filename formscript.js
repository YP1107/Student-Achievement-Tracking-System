function addFormElements(buttonElement, targetListSelector) {
    // Check if button belongs to Awards section
    if ($(buttonElement).closest('.awards-section').find('.add-btn').is(buttonElement)) {
        newRow = $('#form-template').clone(); // Use for Awards section
    } else if ($(buttonElement).closest('.internships-section').find('.add-btn').is(buttonElement)){
        // Button belongs to Internship section
        newRow = $('#internship-template').clone(); // Use for Internship section
    } else if ($(buttonElement).closest('.sem-1-section').find('.add-btn').is(buttonElement)){
        // Button belongs to Sem-1 section
        newRow = $('#sem-1-template').clone(); // Use for sem-1 section
    } else if ($(buttonElement).closest('.sem-2-section').find('.add-btn').is(buttonElement)){
        // Button belongs to Sem-2 section
        newRow = $('#sem-2-template').clone(); // Use for sem-2 section
    } else if ($(buttonElement).closest('.sem-3-section').find('.add-btn').is(buttonElement)){
        // Button belongs to Sem-3 section
        newRow = $('#sem-3-template').clone(); // Use for sem-3 section
    } else if ($(buttonElement).closest('.sem-4-section').find('.add-btn').is(buttonElement)){
        // Button belongs to Sem-4 section
        newRow = $('#sem-4-template').clone(); // Use for sem-4 section
    } else if ($(buttonElement).closest('.sem-5-section').find('.add-btn').is(buttonElement)){
        // Button belongs to Sem-5 section
        newRow = $('#sem-5-template').clone(); // Use for sem-5 section
    } else if ($(buttonElement).closest('.sem-6-section').find('.add-btn').is(buttonElement)){
        // Button belongs to Sem-6 section
        newRow = $('#sem-6-template').clone(); // Use for sem-6 section
    } else if ($(buttonElement).closest('.sem-7-section').find('.add-btn').is(buttonElement)){
        // Button belongs to Sem-7 section
        newRow = $('#sem-7-template').clone(); // Use for sem-7 section
    } else {
        // Button belongs to Exam section
        newRow = $('#exam-template').clone();
    } 

    // Remove unnecessary attributes (like id) from cloned elements
    newRow.removeAttr('id');
    newRow.find('*').removeAttr('id');

    // Show the new row
    newRow.show();

    // Append the new row to the target list
    $(targetListSelector).append(newRow);
}
function removeFormRow(buttonElement) {
    $(buttonElement).closest('.form-row').remove(); // Use closest() to target parent row
  }

  

