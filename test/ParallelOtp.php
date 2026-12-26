<?php

namespace vxm\test\unit\mfa;

use Yii;

use vxm\mfa\Otp;

/**
 * Starts another verify request while the current one is still validating its otp.
 */
class ParallelOtp extends Otp
{
    public $requests = 10;

    public $validated = 0;

    public function validate(string $secretKey, string $otp)
    {
        $this->validated++;

        if (--$this->requests > 0) {
            Yii::$app->user->saveIdentityLoggedIn(Identity::findIdentity('user1'), 0);
            Yii::$app->user->validateOtpByIdentityLoggedIn($otp);
        }

        return parent::validate($secretKey, $otp);
    }
}
