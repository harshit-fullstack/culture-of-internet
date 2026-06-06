// Animation for Key Highlights Section
$(document).ready(function() {
    $('.counter').each(function() {
        var $this = $(this),
            countFrom = $this.attr('data-count'), // Get the starting count
            countTo = $this.attr('data-target'); // Get the target count from data-target attribute

        $({ countNum: countFrom }).animate({
            countNum: countTo
        },
        {
            duration: 3000,
            easing: 'linear',
            step: function() {
                $this.text(Math.ceil(this.countNum)); // Update the displayed count
            },
            complete: function() {
                $this.text(countTo); // Set the final value to the target
            }
        });
    });
});

