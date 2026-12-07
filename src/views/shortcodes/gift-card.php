<form action="<?php echo esc_url($portalUrl .'/gift-card'); ?>" method="GET" class="holray-giftcard-voucher-form">
    <div class="holray-giftcard-voucher-group">
        <?php foreach($amountOptions as $index => $amountOpt): ?>
            <div class="holray-giftcard-voucher-amount">
                <label>
                    <input type="radio" name="amt" class="holray-giftcard-voucher-amount-radio" value="<?php echo esc_attr(intval($amountOpt)); ?>" <?php echo $index === 0 ? 'checked' : '' ?>/>
                    &pound;<?php echo number_format(intval($amountOpt)); ?>
                </label>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="holray-formgroup">
        <label for="holray-gift-amount">Amount</label>
        <input type="number" min="10" name="amount" id="holray-gift-amount" class="holray-formcontrol" placeholder="Amount" value="<?php echo esc_attr(intval($amountOptions[0])); ?>" />
    </div>
    <div class="holray-formgroup holray-btnformgroup">
        <button type="submit" class="holray-btn holray-btn-primary">Continue</button>
    </div>
</form>
