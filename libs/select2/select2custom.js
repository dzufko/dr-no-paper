
const select2draw = function(selector, data = [], changefunction=function(){}) {
    // Check if Select2 is already initialized
    if ($(selector).hasClass('select2-hidden-accessible')) {
        $(selector).select2('destroy');
    }

	$(selector).empty();

    // Initialize Select2 with the given data
    $(selector).select2({
        data: data.map(item => ({
            id: item.id,
            text: item.text,
            selected: item.selected
        }))
    });
	
	$(selector).on("select2:select", function (e) { changefunction(e); });
	$(selector).on("select2:unselect", function (e) { changefunction(e); });

}
