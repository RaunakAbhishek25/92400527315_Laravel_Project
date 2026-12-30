<?php

namespace App\Services;

class GardenServiceCatalog
{
    /**
     * All 6 services provided by GardenCare.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            'plant-care' => [
                'id' => 1,
                'slug' => 'plant-care',
                'name' => 'Plant Care',
                'subtitle' => 'Proper care for healthy and vibrant plants.',
                'category' => 'Horticulture & Botany',
                'icon' => 'bi-flower1',
                'icon_color' => '#18442a',
                'icon_bg' => '#eaf5ed',
                'image' => 'images/services/plant-care.jpg',
                'hero_tagline' => 'Expert Nutrition, Disease Prevention & Botanical Vitality',
                'description' => 'Our comprehensive Plant Care service ensures your flora flourishes year-round. Our certified botanists and horticulturists conduct thorough plant diagnostics, test soil pH and moisture balance, provide targeted organic fertilization, and safely eliminate pests before they cause damage. From delicate flowering perennials to indoor foliage and ornamental shrubs, we give every plant personalized attention.',
                'benefits' => [
                    'Soil diagnostics and tailored botanical nutrient balancing',
                    'Organic pest, fungal, and insect deterrence treatments',
                    'Root health inspection, aeration, and premium repotting',
                    'Species-specific watering and growth monitoring schedules',
                    'Seasonal blooming enhancement and foliage revival',
                    'Continuous leaf dusting, trimming, and vitality checkups',
                ],
                'features' => [
                    ['title' => 'Eco-Friendly', 'desc' => '100% organic, non-toxic plant nutrition'],
                    ['title' => 'Certified Botanists', 'desc' => 'Experienced garden care technicians'],
                    ['title' => 'Health Warranty', 'desc' => 'Visible foliage vibrancy within 14 days'],
                    ['title' => 'Flexible Plans', 'desc' => 'One-time, bi-weekly or monthly visits'],
                ],
                'estimated_duration' => '1 – 2 Hours',
                'recommended_frequency' => 'Bi-weekly or Monthly',
                'price' => 499.00,
                'pricing_estimate' => '₹499 / session',
            ],
            'watering-management' => [
                'id' => 2,
                'slug' => 'watering-management',
                'name' => 'Watering Management',
                'subtitle' => 'Automated and planned watering schedules.',
                'category' => 'Irrigation & Moisture Science',
                'icon' => 'bi-droplet-half',
                'icon_color' => '#0284c7',
                'icon_bg' => '#e6f3fa',
                'image' => 'images/services/watering-management.jpg',
                'hero_tagline' => 'Precision Hydration Systems & Smart Moisture Conservation',
                'description' => 'Proper watering is the lifeblood of any thriving garden. Over-watering suffocates roots while under-watering leads to dehydration and wilting. Our Watering Management solution designs custom hydration schedules, audits existing irrigation pipelines, configures automated drip systems, and optimizes water usage based on soil absorption rates and microclimate forecasts.',
                'benefits' => [
                    'Smart drip and sprinkler system inspection & calibration',
                    'Moisture meter testing to prevent root rot and dry patches',
                    'Water conservation audits saving up to 40% on consumption',
                    'Weather-adaptive timer programming for hot & rainy seasons',
                    'Deep-root hydration protocols for specimen trees & hedges',
                    'Leak detection and nozzle pressure stabilization',
                ],
                'features' => [
                    ['title' => 'Water Saving', 'desc' => 'Conserves water while maximizing root hydration'],
                    ['title' => 'Smart Timers', 'desc' => 'Weather-synced automated irrigation controllers'],
                    ['title' => 'Zero Runoff', 'desc' => 'Targeted root-zone hydration architecture'],
                    ['title' => 'Drip & Spray', 'desc' => 'Specialized micro-emitters for fragile flora'],
                ],
                'estimated_duration' => '2 – 3 Hours',
                'recommended_frequency' => 'Seasonal setup with monthly checkups',
                'price' => 649.00,
                'pricing_estimate' => '₹649 / audit & tune-up',
            ],
            'pruning-and-trimming' => [
                'id' => 3,
                'slug' => 'pruning-and-trimming',
                'name' => 'Pruning and Trimming',
                'subtitle' => 'Keep your plants neat and well-shaped.',
                'category' => 'Arboriculture & Topiary',
                'icon' => 'bi-scissors',
                'icon_color' => '#d97706',
                'icon_bg' => '#fcf4e8',
                'image' => 'images/services/pruning-and-trimming.jpg',
                'hero_tagline' => 'Artisanal Pruning, Aesthetic Shaping & Structural Canopy Health',
                'description' => 'Skillful pruning promotes vigorous new shoots, stimulates abundant blooming, and shapes your greenery into a stunning botanical landscape. We carefully remove diseased, dead, or crossing branches, sculpt perimeter hedges with laser precision, and promote optimal sunlight penetration throughout the canopy.',
                'benefits' => [
                    'Structural pruning to eliminate deadwood and hazard limbs',
                    'Hedge shaping, topiary sculpting, and clean border alignment',
                    'Canopy thinning to boost air circulation and sun penetration',
                    'Post-cut wound sealing and disease barrier application',
                    'Spur pruning for maximized fruit and flower yield',
                    'Complete green debris chipping, mulching, or removal',
                ],
                'features' => [
                    ['title' => 'Precision Cut', 'desc' => 'Sharp, sanitized professional cutting blades'],
                    ['title' => 'Safety Certified', 'desc' => 'Secure equipment for tall hedges and branches'],
                    ['title' => 'Aesthetic Shaping', 'desc' => 'Clean geometric or organic natural contours'],
                    ['title' => 'Mulch Recycling', 'desc' => 'Cuttings converted to nutrient-rich mulch'],
                ],
                'estimated_duration' => '2 – 4 Hours',
                'recommended_frequency' => 'Every 4 to 8 Weeks',
                'price' => 799.00,
                'pricing_estimate' => '₹799 / session',
            ],
            'lawn-maintenance' => [
                'id' => 4,
                'slug' => 'lawn-maintenance',
                'name' => 'Lawn Maintenance',
                'subtitle' => 'Green, clean and well-kept lawns.',
                'category' => 'Turf Care & Grass Health',
                'icon' => 'bi-tree',
                'icon_color' => '#18442a',
                'icon_bg' => '#eaf5ed',
                'image' => 'images/services/lawn-maintenance.jpg',
                'hero_tagline' => 'Lush, Dense, Weed-Free Emerald Lawns Built to Last',
                'description' => 'A velvety green lawn transforms the exterior appeal of your property. Our Lawn Maintenance service delivers razor-sharp mowing at species-optimized cut heights, tight edge definition along flowerbeds and pavers, thatch removal, core aeration, weed suppression, and overseeding to keep your turf plush and resilient.',
                'benefits' => [
                    'Precision rotary & cylinder mowing with pristine striped finish',
                    'Crisp perimeter edging along walkways, curbs, and beds',
                    'Selective weed treatment and organic crabgrass control',
                    'Soil core aeration to relieve soil compaction',
                    'Overseeding and slow-release seasonal turf feeding',
                    'Blade height calibration suited to warm & cool turfgrasses',
                ],
                'features' => [
                    ['title' => 'Striped Finish', 'desc' => 'Golf-course grade lawn patterning'],
                    ['title' => 'Zero Scalping', 'desc' => 'Adjustable deck heights for turf protection'],
                    ['title' => 'Organic Weed Shield', 'desc' => 'Kid-and-pet safe lawn treatments'],
                    ['title' => 'Deep Root Aeration', 'desc' => 'Enhances air, moisture & fertilizer uptake'],
                ],
                'estimated_duration' => '1.5 – 3 Hours',
                'recommended_frequency' => 'Weekly or Bi-weekly',
                'price' => 549.00,
                'pricing_estimate' => '₹549 / visit',
            ],
            'garden-cleaning' => [
                'id' => 5,
                'slug' => 'garden-cleaning',
                'name' => 'Garden Cleaning',
                'subtitle' => 'Remove waste and keep your garden fresh.',
                'category' => 'Groundskeeper & Sanitation',
                'icon' => 'bi-brush',
                'icon_color' => '#495057',
                'icon_bg' => '#f1f3f5',
                'image' => 'images/services/garden-cleaning.jpg',
                'hero_tagline' => 'Deep Sanitization, Debris Clearance & Spotless Outdoor Living',
                'description' => 'Fallen leaves, decomposing organic matter, and weed debris harbor pests and choke root systems. Our Garden Cleaning service sweeps, rakes, deep-cleans garden walkways, clears drainage channels, de-weeds flowerbeds, and composts organic matter to restore an immaculate, welcoming ambiance to your outdoor sanctuary.',
                'benefits' => [
                    'Complete dead foliage, leaf litter, and twig clearance',
                    'Paving stone and pathway sweeping, washing & moss scraping',
                    'Drainage grate inspection and blockage prevention',
                    'Flowerbed tidying, soil loosening, and fresh mulch layering',
                    'Eco-friendly disposal and on-site compost conversion',
                    'Trash sorting and non-organic rubbish removal',
                ],
                'features' => [
                    ['title' => 'Spotless Yards', 'desc' => 'Thorough cleanup leaving zero debris behind'],
                    ['title' => 'Moss Elimination', 'desc' => 'Restore slippery pavers to safe, clean walking surfaces'],
                    ['title' => 'Eco Disposal', 'desc' => '100% green waste recycling & composting'],
                    ['title' => 'Drainage Protection', 'desc' => 'Prevents stagnant water and mosquito breeding'],
                ],
                'estimated_duration' => '2 – 4 Hours',
                'recommended_frequency' => 'Monthly or Seasonal Changeover',
                'price' => 599.00,
                'pricing_estimate' => '₹599 / cleanup',
            ],
            'seasonal-garden-care' => [
                'id' => 6,
                'slug' => 'seasonal-garden-care',
                'name' => 'Seasonal Garden Care',
                'subtitle' => 'Special care for every season.',
                'category' => 'Year-Round Adaptation',
                'icon' => 'bi-sun',
                'icon_color' => '#f59f00',
                'icon_bg' => '#fff9db',
                'image' => 'images/services/seasonal-garden-care.jpg',
                'hero_tagline' => 'Winterizing, Spring Rejuvenation & Monsoon Defense',
                'description' => 'Every season brings distinct challenges: scorching summer heat, heavy monsoon deluges, autumn leaf fall, and chilling winter frost. Our Seasonal Garden Care program prepares your landscape ahead of time with frost blankets, drainage trenches, shade netting, seasonal bulb planting, and tailored fertilization to ensure thriving vitality 365 days a year.',
                'benefits' => [
                    'Spring wake-up: Soil amendment, bulb planting, and mulch renewal',
                    'Summer shield: Heat protection, hydration buffers, and shade cloth setup',
                    'Monsoon defense: Trenching, fungal prevention, and soil wash protection',
                    'Winterizing: Frost guards, tender plant wrap, and root warmth insulation',
                    'Seasonal crop rotation and flowering annual replacements',
                    'Micro-climate assessment and seasonal pruning adjustments',
                ],
                'features' => [
                    ['title' => '365-Day Health', 'desc' => 'Proactive care before harsh weather hits'],
                    ['title' => 'Frost & Heat Shield', 'desc' => 'Protection against extreme temperature swings'],
                    ['title' => 'Yearly Color', 'desc' => 'Continuous blooming cycles throughout the calendar'],
                    ['title' => 'Storm Preparation', 'desc' => 'Staking young trees & securing climbing vines'],
                ],
                'estimated_duration' => 'Full Day or Seasonal Package',
                'recommended_frequency' => 'Quarterly Seasonal Transition',
                'price' => 999.00,
                'pricing_estimate' => '₹999 / seasonal package',
            ],
        ];
    }

    /**
     * Find a service by slug or numeric ID.
     *
     * @param  string|int  $identifier
     * @return array<string, mixed>|null
     */
    public static function find(string|int $identifier): ?array
    {
        $services = self::all();

        // Check if matching slug
        if (isset($services[$identifier])) {
            return $services[$identifier];
        }

        // Check if numeric ID or case-insensitive slug match
        foreach ($services as $service) {
            if ((string)$service['id'] === (string)$identifier || strtolower($service['slug']) === strtolower($identifier)) {
                return $service;
            }
        }

        return null;
    }

    /**
     * Find a service by slug or abort 404.
     *
     * @param  string|int  $identifier
     * @return array<string, mixed>
     */
    public static function findOrFail(string|int $identifier): array
    {
        $service = self::find($identifier);

        if (!$service) {
            abort(404, 'The requested GardenCare service could not be found.');
        }

        return $service;
    }

    /**
     * Get related services (excluding current service).
     *
     * @param  string  $currentSlug
     * @param  int  $limit
     * @return array<string, array<string, mixed>>
     */
    public static function getRelated(string $currentSlug, int $limit = 3): array
    {
        $all = self::all();
        unset($all[$currentSlug]);

        return array_slice($all, 0, $limit, true);
    }
}
