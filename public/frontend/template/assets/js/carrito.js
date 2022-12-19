function restar(idproducto) {
    var myArray = JSON.parse(localStorage.Orden);
    //Find index of specific object using findIndex method.    
    objIndex = myArray.findIndex((obj => obj.id == idproducto));
    if (objIndex == "-1") {
        console.log("no hace nada");
    } else {
        var old = myArray[objIndex].cantidad;
        if (old >= 2) {
            //solo resta si el valor es mayor a 0
            myArray[objIndex].cantidad = Number(old) - Number(1);
            localStorage.Orden = JSON.stringify(myArray);
            //console.log(localStorage.Orden);
        } else if (old === 1){
            myArray.splice(objIndex, 1);
            localStorage.Orden = JSON.stringify(myArray);
            //console.log(localStorage.Orden);
            $("#spinner"+idproducto).hide();
            $("#addtocart"+idproducto).show();
        } 
    }
    carrito();
}


function sumar(idproducto,nombre,precio,imagen) {
    // if (jsonIssues.length === 0) { 
    if (localStorage.getItem("Orden") === null) {
        console.log("It is empty");
        var jsonIssues = []; // new Array
        $("#spinner"+idproducto).show();
        $("#addtocart"+idproducto).hide();
        jsonIssues.push( {"id":idproducto,"cantidad":1,"nombre":nombre,"precio":precio,"imagen":imagen} );
        localStorage.Orden = JSON.stringify(jsonIssues);
    } else {
        var myArray = JSON.parse(localStorage.Orden);
        //Find index of specific object using findIndex method.    
        objIndex = myArray.findIndex((obj => obj.id == idproducto));
        if (objIndex == "-1") {
            console.log("noexistia");
            $("#spinner"+idproducto).show();
            $("#addtocart"+idproducto).hide();
            myArray.push( {"id":idproducto,"cantidad":0,"nombre":nombre,"precio":precio,"imagen":imagen} );
            objIndex = myArray.findIndex((obj => obj.id == idproducto));
        }
        var old = myArray[objIndex].cantidad;
        myArray[objIndex].cantidad = Number(old) + Number(1);
        localStorage.Orden = JSON.stringify(myArray);
        //console.log(localStorage.Orden);
        //});
    }
    carrito();
}

function carrito() {
    var showcart = "";
    var showtotalcart = 0;
    var cartcount = 0;
    var showpreliminaryorder = "";
    var totalitem = 0;
    if (localStorage.getItem("Orden") === null) {
        console.log("null");
        $("#showpreliminaryorder").html("");
        $("#subtotal").html("$0.00");
        $("#totalbolsas").html("$0.00");
        $("#totalcheckout").html("$0.00");
        $("#showcart").html("");
        $("#totalshowcart").html(showtotalcart.toFixed(2));
        $("#cartcount").html(cartcount);
        $("#cartcount2").html(cartcount);
    } else {
        console.log("not null");
        var cart = JSON.parse(localStorage.Orden);
        //var compare = 0;
        $("#showcart").html("");
        $("#showpreliminaryorder").html("");
        cart.forEach((item) => {
            // var url = 'https://supermercadosprime.com/assets/products/'+item.imagen;
            // var img = new Image();
            // img.src = url;
            // if (img.height != 0) {
            //     fotos = item.imagen;
            // } else {
            //     fotos = "logoempty-min.jpg";
            // }
            showcart += '<li><div class="shopping-cart-title"><h4><a href="productprofile.php?productid='+item.id+'">'+item.nombre+'</a></h4><h4><span>'+item.cantidad+' × </span>$'+item.precio+'</h4></div></li>';
            showtotalcart = Number(item.precio * item.cantidad) + Number(showtotalcart);
            cartcount = Number(item.cantidad) + Number(cartcount);
            totalitem = Number(item.precio * item.cantidad);
            showpreliminaryorder += '<tr class="pt-30"><td class="image product-thumbnail pt-40"><img src="assets/products/'+item.imagen+'" alt="#"></td><td class="product-des product-name"><h6 class="mb-5"><a class="product-name mb-10 text-heading" href="productprofile.php?productid='+item.id+'">'+item.nombre+'</a></h6><div class="product-rate-cover"><div class="product-rate d-inline-block"><div class="product-rating" style="width:100%"></div></div><span class="font-small ml-5 text-muted"> (5.0)</span></div>$'+item.precio+'</td><td class="text-center detail-info" data-title="Stock"><form><span class="spinner"><span class="sub" onclick="restar(&#39;'+item.id+'&#39;,&#39;'+item.nombre+'&#39;,&#39;'+item.totalprecio+'&#39;)">-</span><input type="number" min="1" max="100" value="'+item.cantidad+'" /><span class="add" onclick="sumar(&#39;'+item.id+'&#39;,&#39;'+item.nombre+'&#39;,&#39;'+item.totalprecio+'&#39;)">+</span></span></form></td><td class="price" data-title="Price"><h4 class="text-brand">$'+totalitem.toFixed(2)+' </h4></td></tr>';
        });
        
        //<td class="text-center detail-info" data-title="Stock"><form><span class="spinner"><span class="sub" onclick="restar(&#39;'+item.id+'&#39;,&#39;'+item.nombre+'&#39;,&#39;'+item.totalprecio+'&#39;)">-</span><input type="number" min="1" max="100" value="'+item.cantidad+'" /><span class="add" onclick="sumar(&#39;'+item.id+'&#39;,&#39;'+item.nombre+'&#39;,&#39;'+item.totalprecio+'&#39;)">+</span></span></form></td>

        $("#showcart").html(showcart);
        $("#totalshowcart").html(showtotalcart.toFixed(2));
        $("#cartcount").html(cartcount);
        $("#cartcount2").html(cartcount);
        var bolsas = Math.round(Number(cartcount / 8));
        var totalbolsas = Number(bolsas * 0.10); 
        var totalcheckout = Number(showtotalcart + totalbolsas + 1.99);
        //Totales checkout
        $("#showpreliminaryorder").html(showpreliminaryorder);
        $("#subtotal").html(showtotalcart.toFixed(2));
        $("#totalbolsas").html(totalbolsas.toFixed(2));
        $("#totalcheckout").html("$"+totalcheckout.toFixed(2));
    }
}

function emptyCart() {
    console.log("cart emptied");
    localStorage.removeItem('Orden');
    carrito();
}


(function($) {
    $.fn.spinner = function() {
        this.each(function() {
            var el = $(this);

            // add elements
            // el.wrap('<span class="spinner"></span>'//);     
            // el.before('<span class="sub">-</span>');
            // el.after('<span class="add">+</span>');

            // substract
            el.parent().on('click', '.sub', function () {
                if (el.val() > parseInt(el.attr('min')))
                    el.val( function(i, oldval) { return --oldval; });
            });

            // increment
            el.parent().on('click', '.add', function () {
                if (el.val() < parseInt(el.attr('max')))
                    el.val( function(i, oldval) { return ++oldval; });
            });
        });
    };
})(jQuery);

$('input[type=number]').spinner();


var isMobile = false; //initiate as false
// device detection
if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|ipad|iris|kindle|Android|Silk|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i.test(navigator.userAgent) 
    || /1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(navigator.userAgent.substr(0,4))) { 
    isMobile = true;
}
if (isMobile == true) {
    $(".sidemenu").hide();
    $(".slidesdesktop").hide();
    $("#buscadormobile").show();
    $(".slidesmobile").show();
    window.location.replace("https://supermercadosprime.com/mobile/");
}