$( function() {
    $( ".buscador" ).autocomplete({
    minLength: 4,
    //source: projects,
    source: function(request, response) {
        var results = $.ui.autocomplete.filter(projects, request.term);        
        response(results.slice(0, 8));
    },
    focus: function( event, ui ) {
        $( ".buscador" ).val( ui.item.label );
        return false;
    },
    select: function( event, ui ) {
        // $( "#project" ).val( ui.item.label );
        // $( "#project-id" ).val( ui.item.value );
        // $( "#project-description" ).html( ui.item.desc );
        // $( "#project-icon" ).attr( "src", "images/" + ui.item.icon );
        window.location.href = "https://supermercadosprime.com/productprofile.php?productid="+ui.item.id;
        return false;
    }
    })
    .autocomplete( "instance" )._renderItem = function( ul, item ) {
    return $( "<li>" )
        .append( "<div>" + item.label + "<br><span style='color:#3BB77E;'>$" + item.precio + "</span></div>" )
        .appendTo( ul );
    };
});