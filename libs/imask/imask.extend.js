let imaskInstances = [];

// Function to initialize IMask on all input[pattern]
function IMask2(selector) {
    // Destroy existing masks
    imaskInstances.forEach(instance => instance.destroy());
    imaskInstances = [];

    // Apply new masks
    $(selector).each(function(){
        const $input = $(this);
        const patternAttr = $input.attr('pattern');
        if (!patternAttr) return;

        // Convert JS-style regex string with slashes to actual regex
        let regex;
        if (patternAttr.startsWith('/') && patternAttr.lastIndexOf('/') > 0) {
            const lastSlash = patternAttr.lastIndexOf('/');
            const body = patternAttr.slice(1, lastSlash);
            const flags = patternAttr.slice(lastSlash + 1);
            try {
                regex = new RegExp(body, flags);
            } catch (err) {
                console.error("Invalid regex:", patternAttr);
                return;
            }
        } else {
            try {
                regex = new RegExp(patternAttr);
            } catch (err) {
                console.error("Invalid regex:", patternAttr);
                return;
            }
        }

        // Apply IMask
        const maskInstance = IMask($input[0], {
            mask: regex
        });

        // Store instance to destroy later
        imaskInstances.push(maskInstance);
    });
}