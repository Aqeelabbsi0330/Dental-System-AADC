$(document).ready(function () {
    "use strict";
    let invoice = $('#invoice').html();

    let clearInvoice = $('meta[name="clear-invoice-html"]').attr('content');
    if(clearInvoice)
        $('#invoice').html('');

    $(document).on('click', '.m-add', function () {
        var newRow;

        // Check if we are on the create page or edit page
        if ($('#invoice-body').length) {
            // Create page: Clone from invoice-body
            newRow = $('#invoice-body tr:first').clone();
            newRow.find('input').not('.quantity, .sub_total').attr('readonly', false); // Allow editing
            newRow.find('input.quantity').val(1).attr('readonly', true); // Quantity is always readonly with value 1
            newRow.find('input.sub_total').attr('readonly', true);
            newRow.find('input.discount').attr('readonly', false);
            // Subtotal is readonly
            newRow.find('input').not('.quantity').val(''); // Clear other input values
            newRow.find('textarea').val(''); // Clear textarea values
            $('#invoice-body').append(newRow);
        } else if ($('#invoice').length) {
            // Edit page: Clone from invoice
            newRow = $('#invoice tr:first').clone();
            newRow.find('input').not('.quantity, .sub_total').attr('readonly', false);// Allow editing
            newRow.find('input.quantity').val(1).attr('readonly', true); // Quantity is readonly with value 1
            newRow.find('input.sub_total').attr('readonly', true);
            newRow.find('input.discount').attr('readonly', false);// Subtotal is readonly
            newRow.find('input').not('.quantity').val(''); // Clear other input values
            newRow.find('textarea').val(''); // Clear textarea values
            $('#invoice').append(newRow);
        }

        calculateSubtotalsAndTotals();
    });


    $(document).on('click', '.m-remove', function () {
        var confirmed = confirm('Are you sure you want to delete this item?');

        if (confirmed) {
            $(this).parent().parent().remove(); // Remove the element
            calculateSubtotalsAndTotals(); // Call your function to update totals
        }
    });

    let total = parseFloat($('meta[name="invoice-total"]').attr('content'));
    let grand_total = parseFloat($('meta[name="invoice-grand-total"]').attr('content'));
    let  totalDiscount = parseFloat($('meta[name="invoice-total-discount"]').attr('content'));

    console.log(total, grand_total);

    // function calculateSubtotalsAndTotals() {
    //     $('.quantity, .price').each(function () {
    //         let quantity = $(this).closest('tr').find('.quantity').val();
    //         quantity = isNaN(quantity) ? 0 : parseFloat(quantity);
    //         quantity = parseFloat(quantity.toFixed(2));

    //         let price = $(this).closest('tr').find('.price').val();
    //         price = isNaN(price) ? 0 : parseFloat(price);
    //         price = parseFloat(price.toFixed(2));

    //         if (isNaN(price) || isNaN(quantity))
    //             $(this).closest('tr').find('.sub_total').val(null);
    //         else {
    //             let subTotal = quantity * price;
    //             $(this).closest('tr').find('.sub_total').val(subTotal.toFixed(2));
    //         }
    //     });

    //     total = 0;
    //     $('.sub_total').each(function() {
    //         let st = $(this).val();
    //         if (st && !isNaN(st))
    //             total += parseFloat(st);
    //     });
    //     $('.total').val(total.toFixed(2));

    //     calculateDiscount();
    // }



    // $(document).on('change keyup', '.quantity, .price', function () {
    //     calculateSubtotalsAndTotals();
    // });

    // $(document).on('change keyup', '.discount_percentage', function () {
    //     calculateDiscount();
    // });

    // $(document).on('change keyup', '.vat_percentage', function () {
    //     calculateVatPercentage();
    // });

    // $(document).on('change keyup', '.discount', function () {
    //     $('.discount_percentage').val(0.00);
    //     calculateVat();
    // });

    // $(document).on('change keyup', '.vat', function () {
    //     $('.vat_percentage').val(0.00);
    //     calculateVat();
    // });

    // $(document).on('change keyup', '.paid', function () {
    //     calculatePaid();
    // });

    // function calculateDiscount() {
    //     let discount_percentage = $('.discount_percentage').val();
    //     discount_percentage = (!discount_percentage.length || isNaN(discount_percentage)) ? 0 : parseFloat(discount_percentage);
    //     discount_percentage = parseFloat(discount_percentage.toFixed(2));

    //     if (discount_percentage > 0) {
    //         let discount = (discount_percentage / 100) * total;
    //         $('.discount').val(discount.toFixed(2));
    //     }

    //     calculateVat();
    // }
//     function calculateDiscount() {
//     total = 0;

//     $('#invoice-body tr').each(function () {
//         let quantity = parseFloat($(this).find('.quantity').val()) || 0;
//         let price = parseFloat($(this).find('.price').val()) || 0;
//         let subTotal = quantity * price;

//         let discount_percentage = parseFloat($(this).find('.discount_percentage').val()) || 0;
//         let discount_amount = (discount_percentage / 100) * subTotal;

//         // Set discount amount in that row's discount field
//         $(this).find('.discount').val(discount_amount.toFixed(2));

//         // Update sub_total after discount
//         let afterDiscount = subTotal - discount_amount;
//         $(this).find('.sub_total').val(afterDiscount.toFixed(2));

//         // Add to total
//         total += afterDiscount;
//     });

//     $('.total').val(total.toFixed(2));

//     calculateVat();
// }


    // function calculateVatPercentage() {
    //     let discount = $('.discount').val();
    //     discount = (!discount.length || isNaN(discount)) ? 0 : parseFloat(discount);

    //     let vat_percentage = $('.vat_percentage').val();
    //     vat_percentage = (!vat_percentage.length || isNaN(vat_percentage)) ? 0 : parseFloat(vat_percentage);
    //     vat_percentage = parseFloat(vat_percentage.toFixed(2));

    //     total = parseFloat(total.toFixed(2));
    //     grand_total = total - discount;
    //     let vat = (vat_percentage / 100) * (grand_total);
    //     grand_total += vat;
    //     $('.vat').val(vat.toFixed(2));
    //     $('.grand_total').val(grand_total.toFixed(2));

    //     calculatePaid();
    // }
    function calculateSubtotalsAndTotals() {
        total = 0;
        grand_total = 0;
        totalDiscount = 0;

    $('#invoice-body tr').each(function () {
        let quantity = parseFloat($(this).find('.quantity').val()) || 0;
        let price = parseFloat($(this).find('.price').val()) || 0;
        let discount_amount = parseFloat($(this).find('.discount').val()) || 0;
        console.log(discount_amount);
        let subTotal = quantity * price;

        // Discount Percentage
        let discount_percentage = parseFloat($(this).find('.discount_percentage').val()) || 0;
        // let discount_amount = (discount_percentage / 100) * subTotal;
        // console.log(discount_percentage);
        // console.log(discount_amount);

        // Show discount in readonly field
        // $(this).find('.discount').val(discount_amount.toFixed(2));
        // $(this).find('.discount').val(discount_amount);

        // Subtotal after discount
        // let afterDiscount = subTotal - discount_amount;
          let afterDiscount = subTotal - discount_amount;
        // console.log(afterDiscount);
        // console.log($('#invoice-body tr:first .sub_total').val(123.45));
        // Show in subtotal column
        if (afterDiscount < 0) afterDiscount = 0;
        $(this).find('.sub_total').val(afterDiscount.toFixed(2));

        // Add to total
        total += afterDiscount;
        totalDiscount += discount_amount;
        // console.log(totalDiscount)
        // grand_total += afterDiscount;
    });
        console.log(grand_total);
    // Update total
    $('.total').val(total.toFixed(2));
    $('.total_discount_amount').val(totalDiscount.toFixed(2));
// $('.grand_total').val(grand_total.toFixed(2));
    // Recalculate VAT, Paid etc.
        calculateVat();
        calculatePaid()
}

$(document).on('change keyup', '.quantity, .price, .discount_percentage,.discount', function () {
    calculateSubtotalsAndTotals();
});

$(document).on('change keyup', '.vat_percentage', function () {
    calculateVatPercentage();
});

$(document).on('change keyup', '.vat', function () {
    $('.vat_percentage').val(0.00);
    calculateVat();
});

$(document).on('change keyup', '.paid', function () {
    calculatePaid();
});
// function calculateVatPercentage() {
//     let vat_percentage = parseFloat($('.vat_percentage').val()) || 0;

//     total = parseFloat(total.toFixed(2));
//     let vat = (vat_percentage / 100) * total;
//     grand_total = total + vat;

//     $('.vat').val(vat.toFixed(2));
//     $('.grand_total').val(grand_total.toFixed(2));

//     calculatePaid();
    // }


function calculateVat() {
    let vat = parseFloat($('.vat').val()) || 0;

    total = parseFloat(total.toFixed(2));
    grand_total = total + vat;

    $('.grand_total').val(grand_total.toFixed(2));
    calculatePaid();
}
function calculateVatPercentage() {
    let vat_percentage = parseFloat($('.vat_percentage').val()) || 0;

    total = parseFloat(total.toFixed(2));
    let vat = (vat_percentage / 100) * total;
    grand_total = total + vat;

    $('.vat').val(vat.toFixed(2));
    $('.grand_total').val(grand_total.toFixed(2));

    calculatePaid();
}
    // function calculateVat() {
    //     let discount = $('.discount').val();
    //     discount = (!discount.length || isNaN(discount)) ? 0 : parseFloat(discount);

    //     let vat = $('.vat').val();
    //     vat = (!vat.length || isNaN(vat)) ? 0 : parseFloat(vat);

    //     total = parseFloat(total.toFixed(2));
    //     grand_total = total - discount;
    //     grand_total += vat;
    //     $('.grand_total').val(grand_total.toFixed(2));

    //     calculatePaid();
    // }

    // function calculatePaid() {
    //     let paid = $('.paid').val();
    //     paid = (!paid.length || isNaN(paid)) ? 0 : parseFloat(paid);
    //     paid = parseFloat(paid.toFixed(2));

    //     grand_total = parseFloat(grand_total.toFixed(2));
    //     let due = grand_total - paid;
    //     $('.due').val(due.toFixed(2));
    // }
    function calculatePaid() {
    let paid = parseFloat($('.paid').val()) || 0;
    grand_total = parseFloat(grand_total.toFixed(2));
    let due = grand_total - paid;
    $('.due').val(due.toFixed(2));
}

    $('#doctor_id').on('change', function() {
        var doctorId = $(this).val();
        $.ajax({
            url: fetchCommissionUrl,
            type: 'GET',
            data: { doctor_id: doctorId },
            success: function(data) {
                if (data.success) {
                    $('#commission_percentage').val(data.commission_percentage);
                    $('#commission_percentage').prop('readonly', true);
                } else {
                    alert('Failed to fetch commission percentage');
                }
            },
            error: function(xhr, status, error) {
                alert('Error: ' + error);
            }
        });
    });

      // Get the base URL from the meta tag

    // Run calculations on load
    calculateSubtotalsAndTotals();




});
