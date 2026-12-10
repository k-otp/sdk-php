<?php

namespace KOtp\Sdk\Generated\Verify;

use Microsoft\Kiota\Abstractions\Enum;

class VerifyPostResponse_reasonCode extends Enum {
    public const A_L_R_E_A_D_Y__V_E_R_I_F_I_E_D = "ALREADY_VERIFIED";
    public const E_X_P_I_R_E_D = "EXPIRED";
    public const M_A_X__A_T_T_E_M_P_T_S = "MAX_ATTEMPTS";
    public const M_I_S_M_A_T_C_H = "MISMATCH";
    public const N_O_T__F_O_U_N_D = "NOT_FOUND";
    public const R_E_P_L_A_C_E_D = "REPLACED";
}
