<div class="container ">
    <div class="quote-box">
        <span class="quote-title">Get Free Quote</span>

        <form method="post" id="quoteform" onsubmit="return false">
            <div class="row g-3 align-items-center justify-content-center">

                <!-- Name -->
                <div class="col-md-2 col-6">
                    <input type="text" name="name" class="form-control quote-input"
                        placeholder="Your Name*"
                        aria-label="Enter your full name">
                </div>

                <!-- Phone -->
                <div class="col-md-2 col-6">
                    <input type="tel" name="phone" class="form-control quote-input"
                        placeholder="Phone Number*"
                        aria-label="Enter your phone number">
                </div>

                <!-- Email -->
                <div class="col-md-2 col-6">
                    <input type="email" name="email" class="form-control quote-input"
                        placeholder="Email"
                        aria-label="Enter your email">
                </div>

                <!-- From -->
                <div class="col-md-2 col-6">
                    <input type="text" name="mfrom" class="form-control quote-input"
                        placeholder="Pickup Location"
                        aria-label="Enter pickup location">
                </div>

                <!-- To -->
                <div class="col-md-2 col-6">
                    <input type="text" name="mto" class="form-control quote-input"
                        placeholder="Drop Location"
                        aria-label="Enter drop location">
                </div>

                <!-- Submit -->
                <div class="col-md-2 col-12 text-center">
                    <button id="submitbquoteform" class="btn quote-form-btn">
                        Get A Quote
                    </button>
                </div>

            </div>
            <div id="resultquotefrom" class="mt-3"></div>
        </form>
    </div>
</div>
<style>

    .quote-box {
        background: #fff;
        padding: 17px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        margin-top: 13px;
    }

    .quote-title {
        text-align: center;
        color: var(--primary-color);
        font-weight: 600;
        font-size: 1.6rem;
        margin-bottom: 25px;
    }

    /* Inputs */
    .quote-input {
        height: 50px;
        border-radius: 8px;
        border: 1px solid #ddd;
        font-size: 14px;
    }

    .quote-input:focus {
        border-color: var(--secondary-color);
        box-shadow: 0 0 6px rgba(223, 139, 55, 0.4);
    }

    /* Button */
    .quote-form-btn {
        width: 100%;
        height: 50px;
        background: var(--secondary-color);
        color: #fff;
        font-weight: 600;
        border-radius: 8px;
        border: none;
        transition: all 0.3s ease;
    }

    .quote-form-btn:hover {
        background: var(--primary-color);
    }
</style>
<script type="text/javascript">
    $(function() {
        $('#submitbquoteform').click(function() {
            $.ajax({
                type: "POST",
                url: "<?php echo site_url('contacts/booking') ?>",
                data: $("#quoteform").serialize(),
                beforeSend: function() {
                    $('#resultquotefrom').html('<p style="color:red">Please wait...</p>');
                },
                success: function(data) {
                    $('#resultquotefrom').empty();
                    if (data == '1') {
                        data = "<div class='alert alert-success'><p style='color:green;'>Thank you! Your quote request successfully submitted. We'll respond soon.</p></div>";
                        $("#quoteform").trigger('reset');
                    }
                    $('#resultquotefrom').html(data);
                }
            });
        });
    });
</script>