<?php 
$PAGE_TITLE = "Teacher Training";
// Include configuration file   
require_once ('../includes/config.php');  
require_once ('../includes/public.php');  
require_once('../includes/_head.php');
// require_once('includes/nav.php');
global $SITELANG;

if(isset($_GET['workshop'])) {
    $WORKSHOP_PARAM = strtolower($_GET['workshop']);
} else {
    $WORKSHOP_PARAM = 'tt';
}

switch ($WORKSHOP_PARAM) {
    case 'tt':
        // code...
        $WORKSHOP_NAME = 'Teacher Training';
        break;
    case 'ch':
        // code...
        $WORKSHOP_NAME = 'Inspo Choreography';
        break;
    
    default:
        // code...
        $WORKSHOP_NAME = 'Teacher Training';
        break;
}



?>

<style>
    .workshop-terms {flex-wrap: wrap; }
    
    .workshop-terms--item {flex-basis: calc(100%/3.5); }
    
    .workshop-terms--item_capacity { position: absolute; top: calc(var(--gap) * 2); text-transform: uppercase; color: var(--LKBA-green); left: 50%; transform: translateX(-50%); }

    .pointer-none { pointer-events: none; }

</style>
                
        <div class="section section-mar-T full-bleed section-hp-content scroll-trigger">
            <h1 class="page-title padded-content">Přihláška na <?php echo $WORKSHOP_NAME; ?></h1>
            
                                    
            <div class="flow">
                
                <div class="wp-block-group padded-content">
                    <div class="wp-block-group__inner-container is-layout-constrained wp-block-group-is-layout-constrained">
                        <p class="plain ">Děkujeme za váš zájem o&nbsp;workshop. Přihlaste&nbsp;se prostřednictvím následujícího formuláře a&nbsp;přidejte se k&nbsp;nám na den plný pohybu a&nbsp;inspirace! Po&nbsp;vyplnění přihlášky se vám do 5ti dnů&nbsp;ozvu. <br>Těším se na setkání na workshopu právě s&nbsp;vámi.</p>
                        <p class="plain ">Lenka Krejčová</p>
                    </div>
                </div>
                <div class="wp-block-group padded-content signup-form--wrapper mar-T pad-B">
                <!-- MESSAGE ON FORM SUBMIT ERROR OR SUCCESS -->
                    <h2 class="message" id="contact-no-js">Pro odeslání zprávy je třeba povolit javascript v nastavení prohlížeče</h2>
                    <div class="signup-form--submit_message pad-B hidden" id="contact-submitted">
                        <h2 class="color-green" style="color:var(--LKBA-green)">Hotovo, odesláno, děkujeme!<br>Potvrzení a další info najdete v&nbsp;e-mailu.</h2>
                    </div>
                    <div class="signup-form--submit_message pad-B hidden" id="contact-error">
                        <h2 class="color-red" style="color:var(--LKBA-red)">Něco se pokazilo!<br>Přihlášku se nepodařilo odeslat, zkuste to prosím&nbsp;později.</h2>
                    </div>
                    <div class="signup-form--submit_message" id="">
                        <h2 class="message" id="">Vyberte si termín</h2>
                    </div>
                    <!-- SIGNUP FORM HIDDEN BY DEFAULT -->
                    <div class="signup-form-container " id="">
                        <form action="" id="signup-formID" class="signup-form" method="post" accept-charset="UTF-8" >
                            <div class="signup-form--inner" id="">
                                <div class="signup-form--inner_row mar-B-0">
                                    <label ><?php echo $LABEL_COMING; ?> <span style="color: red;">*</span></label>
                                </div>

                                <div class="signup-form--inner_row flex-row workshop-terms full-W">
                                   <?php 
                                        $idToParse = $WORKSHOP_PARAM;
                                        $result = printMarkupById($idToParse, true);
                                        print($result);
                                    ?>
                                </div>
                                <div class="signup-form--inner_row flex-col">
                                    <label for="name"><?php echo $LABEL_NAME; ?> <span style="color: red;">*</span></label>
                                    <input type="text" name="LKBAparams[name]" class="required email" id="name" placeholder="Jméno Příjmení" required>
                                </div>
                                <div class="signup-form--inner_row flex-col">
                                    <label for="name"><?php echo $LABEL_EMAIL; ?> <span style="color: red;">*</span></label>
                                    <input type="email" name="LKBAparams[email]" class="required email" id="name" placeholder="email@email.cz" required>
                                </div>
                                <div class="signup-form--inner_row flex-col">
                                    <label for="name"><?php echo $LABEL_PHONE; ?> <span style="color: red;">*</span></label>
                                    <input type="phone" name="LKBAparams[phone]" class="required email" id="name" placeholder="+420…" required>
                                </div>
                               <!--  <div class="signup-form--inner_row flex-col">
                                    <label for="name"><?php #echo $LABEL_ADDRESS; ?> <span style="color: red;">*</span></label>
                                    <input type="phone" name="LKBAparams[address_inv]" class="required email" id="name" placeholder="" required>
                                </div> -->
                                <div class="signup-form--inner_row flex-col">
                                    <label for="name"><?php echo $LABEL_FOI; ?> <span style="color: red;">*</span></label>
                                    <input type="text" name="LKBAparams[foi]" maxlength="150" class="required email" id="name" placeholder="" required>
                                </div>
                                <div class="signup-form--inner_row flex-col">
                                    <label for="name"><?php echo $LABEL_LIMIT; ?> <span style="color: red;">*</span></label>
                                    <input type="text" name="LKBAparams[limit]" maxlength="150" class="required email" id="name" placeholder="" required>
                                </div>
                                <div class="signup-form--inner_row flex-col">
                                    <div class="form-group">
                                        <input type="checkbox" name="LKBAparams[inv_true]" maxlength="200" class="custom-checkbox" data-group="invoice" id="want_invoiceID" value="true">
                                        <label for="want_invoiceID"><?php echo $LABEL_INVOICE; ?> </label>
                                    </div>
                                </div>
                                <div class="signup-form--inner_row flex-col optional rolled-up">
                                    <label for="inv_name"><?php echo $LABEL_INV_NAME; ?> </label>
                                    <input type="text" name="LKBAparams[inv_name]" maxlength="50" class=" email" id="inv_name" placeholder="" >
                                </div>
                                <div class="signup-form--inner_row flex-col optional rolled-up">
                                    <label for="inv_address"><?php echo $LABEL_INV_ADDRESS; ?> </label>
                                    <input type="text" name="LKBAparams[inv_address]" maxlength="100" class=" email" id="inv_address" placeholder="" >
                                </div>
                                <div class="signup-form--inner_row flex-col optional rolled-up">
                                    <label for="inv_vat"><?php echo $LABEL_INV_VAT; ?> </label>
                                    <input type="text" name="LKBAparams[vat]" maxlength="10" class=" email" id="inv_vat" placeholder="" >
                                </div>
                                <div class="signup-form--inner_row flex-col optional rolled-up">
                                    <label for="inv_dic"><?php echo $LABEL_INV_DIC; ?> </label>
                                    <input type="text" name="LKBAparams[dic]" maxlength="10" class=" email" id="inv_dic" placeholder="" >
                                </div>

                                <div class="signup-form--inner_row flex-col">
                                    <div class="form-group">
                                        <input type="checkbox" name="LKBAparams[legal]" maxlength="20" class="custom-checkbox" value="true" required>
                                        <label for="want_invoiceID"><?php echo $LABEL_LEGAL_START; ?><a target="_blank" style="text-decoration: underline;" class="strong" href="<?php echo $LEGAL_LINK_URL ?>"><?php echo $LABEL_LEGAL_LINK; ?></a>*</label>
                                    </div>
                                </div>

                                <div class="signup-form--inner_row flex-col">
                                    <button type="submit" id="submit-btnID" name="submit" class="btn submit-btn form-submit btn-major" disabled >Odeslat</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- PASSED TERMS -->
                    <div class="signup-form-container mar-T" id="">
                        <div class="signup-form--inner" id="">
                            <div class="signup-form--inner_row mar-B-0">
                                <label ><?php echo $LABEL_PASSED; ?></label>
                            </div>
                            <div class="signup-form--inner_row flex-row workshop-terms full-W">
                                <?php 
                                    $idToParse = $WORKSHOP_PARAM;
                                    $result = printMarkupById($idToParse, false);
                                    print($result);
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            
            </div>
        </div>
        <div class="section section-footer scroll-trigger mar-T full-bleed">
            <div class="padded-content footer-cols">
                <div class="footer-col footer-col_LABEL">
                    <h2 class="footer-col--headline">Sledujte nás</h2>
                </div>
                
                <div class="menu-social-links-menu-container">
                    <ul id="menu-social-links-menu" class="menu">
                        <li id="menu-item-27" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-27"><a href="https://www.facebook.com/lenkakrejcovabarreacademy/">facebook</a></li>
                        <li id="menu-item-28" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-28"><a href="https://www.instagram.com/lenka_krejcova_barre_academy/">instagram</a></li>
                    </ul>
                </div>
            </div>
        </div>

<?php
?>
    </div> <!-- END wrapper -->

<?php 
    // require_once('includes/_foot.php');
    require_once('../includes/_foot.php');
?>

<script>
    (function(){
       /* POP UP SIGNUP FORM */
            let _contactForm =  document.getElementById('signup-formID');
            let _contactSubmitBtn = document.getElementById('submit-btnID');
            let _contactAction = '';
            let _workshopItems = document.querySelectorAll("input[name='LKBAparams[eventID]']");
            // let _workshopItems = document.querySelectorAll(".workshop-id-input");

            function listenToWorkshopItemChange() {
                if(!_workshopItems) return;
                for(let i=0; i<_workshopItems.length; ++i) {
                    _workshopItems[i].addEventListener( 'change', function() {
// console.log(this.value);      
                    _contactAction = 'LKBA-form-submit.php?workshop=' + this.value;            
                    });
                }
            }
            listenToWorkshopItemChange();

// SENDING MAIL WITH EMAIL SIGNUP.

            // Display the hidden form.
            _contactForm.classList.remove('hidden');
            // Remove the "no javascript" messages
            const element = document.getElementById('contact-no-js');
            if (element) {
                element.remove();
            }
            
            /**/
            // Wait for a mouse to move, indicating they are human.
            document.body.addEventListener('mousemove', function() {
                // Unlock the form                
                _contactForm.setAttribute('action', _contactAction);
                _contactSubmitBtn.disabled = false;
            });

            // A tab or enter key pressed can also indicate they are human.
            document.body.addEventListener('keydown', function(e) {
                if ((e.keyCode === 9) || (e.keyCode === 13)) {
                    // Unlock the form
                    const contactForm = document.getElementById('contact-form'); // Assuming ID, adjust selector as needed
                    const contactButton = document.getElementById('contact-button'); // Assuming ID, adjust selector as needed
                    
                    _contactForm.setAttribute('action', _contactAction);
                    _contactSubmitBtn.disabled = false;
                }
            });

            // Mark the form as submitted.
            _contactSubmitBtn.click(function () {
                _contactForm.addClass('js-submitted');
            });

            // Display messages.
            if (location.search.substring(1) !== '') {
                switch (location.search.substring(1)) {
                    case 'odeslano':
                    document.getElementById('contact-submitted').classList.remove('hidden');
                    break;

                    case 'chyba':
                    document.getElementById('contact-error').classList.remove('hidden');
                    break;
                }
            }

        
    })();
</script>


