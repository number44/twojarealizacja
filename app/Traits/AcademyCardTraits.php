<?php
namespace App\Traits;

use App\Services\AcademyService;
use App\Services\AcademyDetailsService;
use App\Services\AcademyDetailsTabService;
use DateTime;
class AcademyCardTraits
{
    private $academyService;


    private $academy;

    public function __construct($academy_id)
    {
        $this->academyService = new AcademyService();
        $this->academy = $this->academyService->getOneWhere(['id' => $academy_id]);
    }


    public function getPromotionColor()
    {
        $currentDate = new DateTime(); // Get the current date and time

        // 1. Check promo_gold_end
        if (!empty($this->academy->promo_gold_end)) {
            $promo_gold_end = new DateTime($this->academy->promo_gold_end);
            if ($promo_gold_end > $currentDate) {
                return "GOLD";
            }
        }

        // 2. Check promo_silver_end
        if (!empty($this->academy->promo_silver_end)) {
            $promo_silver_end = new DateTime($this->academy->promo_silver_end);
            if ($promo_silver_end > $currentDate) {
                return "SILVER";
            }
        }

        // 3. Check promo_bronze_end
        if (!empty($this->academy->promo_bronze_end)) {
            $promo_bronze_end = new DateTime($this->academy->promo_bronze_end);
            if ($promo_bronze_end > $currentDate) {
                return "BRONZE";
            }
        }

        // 4. Return "inactive" if no active promotion is found
        return "INACTIVE";
    }

    public function isBasic()
    {
        $promo_bronze_end = new DateTime($this->academy->promo_bronze_end);
        $timestamp = ($promo_bronze_end instanceof DateTime) ? $promo_bronze_end->getTimestamp() : strtotime($promo_bronze_end);
        $currentTimestamp = time();
        if ($timestamp < $currentTimestamp) {
            $isBasic = true;
        } else {
            $isBasic = false;
        }
        if ($this->academy->promo_bronze_end == null) {
            return true;
        }
        return $isBasic;
    }

}