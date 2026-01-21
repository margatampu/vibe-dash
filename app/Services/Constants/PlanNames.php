<?php

namespace App\Services\Constants;

trait PlanNames
{
    /**
     * Plans code const
     * Note: Notify other services such as reporting, dsa and sso for each plan addition
     */
    const string NEOP_PLUS_CODE = 'neop_plus';

    const string PRO_CODE = 'pro';

    const string NEO_PREP_PLUS_CODE = 'neo_prep_plus';

    const string NEO_JR_PLUS_CODE = 'neojr_plus';

    const string GUANGHUA_CODE = 'guanghua';

    const string UCAS_CODE = 'ucas';

    /**
     * Plans name const
     */
    const string NEOP_PLUS_NAME = 'neo+ (Ages 16-Adult: 11 CEFR Levels)';

    const string PRO_NAME = 'neo (Ages 16-Adult: 6 CEFR Levels)';

    const string NEO_PREP_PLUS_NAME = 'neoPrep+ (Ages 11-19: 11 CEFR Levels)';

    const string NEO_JR_PLUS_NAME = 'neoJunior+';

    const string GUANGHUA_NAME = 'Guanghua';

    const string UCAS_NAME = 'UCAS';

    /**
     * Plans short name const
     */
    const string NEOP_PLUS_SHORT_NAME = 'neo+';

    const string PRO_SHORT_NAME = 'neo';

    const string NEO_PREP_PLUS_SHORT_NAME = 'neoPrep+';

    const string NEO_JR_PLUS_SHORT_NAME = 'neoJr+';

    const string GUANGHUA_SHORT_NAME = 'Guanghua';

    const string UCAS_SHORT_NAME = 'UCAS';
}
