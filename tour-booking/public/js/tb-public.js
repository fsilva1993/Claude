/* Tour Booking — Public JS */
(function ($) {
    'use strict';

    var currentTourPrice = 0;

    /* ── Modal ── */
    function openModal(tourId, tourName, tourPrice) {
        currentTourPrice = parseFloat(tourPrice) || 0;
        $('#tb-modal-title').text(tourName || TB.i18n.select_schedule);
        if (tourId) {
            $('#tb_tour_id').val(tourId).trigger('change');
        }
        $('#tb-booking-modal').fadeIn(200);
        $('body').css('overflow', 'hidden');
    }

    function closeModal() {
        $('#tb-booking-modal').fadeOut(200);
        $('body').css('overflow', '');
        resetForm();
    }

    $(document).on('click', '.tb-open-booking', function () {
        var $btn = $(this);
        openModal($btn.data('tour-id'), $btn.data('tour-name'), $btn.data('tour-price'));
    });

    $(document).on('click', '.tb-modal-close, .tb-modal-overlay', closeModal);

    $(document).keyup(function (e) {
        if (e.key === 'Escape') closeModal();
    });

    /* ── Load schedules on tour change ── */
    $(document).on('change', '#tb_tour_id', function () {
        var tourId = $(this).val();
        var $schedSel = $('#tb_schedule_id');
        var $priceTag = $('.tb-price-preview');

        currentTourPrice = parseFloat($(this).find(':selected').data('price')) || 0;
        updateTotal();

        $schedSel.html('<option value="">' + TB.i18n.loading + '</option>');

        if (!tourId) {
            $schedSel.html('<option value="">' + TB.i18n.select_schedule + '</option>');
            return;
        }

        $.post(TB.ajax_url, {
            action: 'tb_get_schedules',
            nonce: TB.nonce,
            tour_id: tourId
        }, function (resp) {
            if (resp.success && resp.data.length) {
                var opts = '<option value="">' + TB.i18n.select_schedule + '</option>';
                $.each(resp.data, function (i, s) {
                    opts += '<option value="' + s.id + '" data-spots="' + s.spots + '">' + s.label + '</option>';
                });
                $schedSel.html(opts);
            } else {
                $schedSel.html('<option value="">' + TB.i18n.no_schedules + '</option>');
            }
        });
    });

    /* ── Update total price ── */
    function updateTotal() {
        var people = parseInt($('#tb_num_people').val(), 10) || 1;
        var total  = currentTourPrice * people;
        if (currentTourPrice > 0) {
            $('.tb-total-box').show();
            $('.tb-total-amount').text('$' + total.toFixed(2));
            $('.tb-price-preview').text('× $' + currentTourPrice.toFixed(2) + '/persona');
        } else {
            $('.tb-total-box').hide();
        }
    }

    $(document).on('input change', '#tb_num_people', updateTotal);

    /* ── Validate max spots ── */
    $(document).on('change', '#tb_schedule_id', function () {
        var spots = parseInt($(this).find(':selected').data('spots'), 10) || 0;
        if (spots) {
            $('#tb_num_people').attr('max', spots);
        }
    });

    /* ── Submit booking ── */
    $(document).on('submit', '#tb-booking-form', function (e) {
        e.preventDefault();
        var $form = $(this);
        var $btn  = $('#tb-submit-btn');
        var $msg  = $('#tb-form-message');

        $msg.hide().removeClass('tb-message-success tb-message-error');

        var data = {
            action:           'tb_submit_booking',
            nonce:            TB.nonce,
            tour_id:          $('#tb_tour_id').val(),
            schedule_id:      $('#tb_schedule_id').val(),
            first_name:       $('#tb_first_name').val().trim(),
            last_name:        $('#tb_last_name').val().trim(),
            email:            $('#tb_email').val().trim(),
            phone:            $('#tb_phone').val().trim(),
            num_people:       $('#tb_num_people').val(),
            special_requests: $('#tb_special_requests').val()
        };

        $btn.prop('disabled', true).html('<span class="tb-spinner"></span> Procesando...');

        $.post(TB.ajax_url, data, function (resp) {
            if (resp.success) {
                $msg.addClass('tb-message-success').html(resp.data.message).show();
                $form[0].reset();
                $('.tb-total-box').hide();
                $('#tb_schedule_id').html('<option value="">— Selecciona un tour —</option>');
            } else {
                $msg.addClass('tb-message-error').text(resp.data.message || TB.i18n.booking_error).show();
            }
        }).fail(function () {
            $msg.addClass('tb-message-error').text(TB.i18n.booking_error).show();
        }).always(function () {
            $btn.prop('disabled', false).text('Confirmar Reserva');
        });
    });

    function resetForm() {
        var $form = $('#tb-booking-form');
        $form[0].reset();
        $('#tb-form-message').hide();
        $('.tb-total-box').hide();
        $('#tb_schedule_id').html('<option value="">— Primero selecciona un tour —</option>');
        currentTourPrice = 0;
    }

})(jQuery);
