/*Delete list */
DELETE FROM skills_and_subcategories WHERE id IN (924, 1070, 1100, 1138, 1197, 1274, 1310, 1363, 1407, 1418,  1528, 1679, 1723,
 1743, 1786, 1791, 1811, 1880, 2180, 2208, 2209, 2210, 2215, 2233, 2254, 2277, 2498, 2505, 2506, 2507, 2508, 2509, 2511, 2512, 2513, 2514, 2515, 2516, 2517, 2518, 2519, 2520, 2521, 2522, 2523, 2524, 2525, 2531, 2532, 2533, 2534, 2535, 2536, 2537, 2538, 2539, 2540, 2541, 2542,
 2544, 2545, 2547, 2550, 2551, 2552, 2553, 2554, 2555, 2556, 2557, 2558, 2559, 2560, 2561, 2562, 2563, 2564, 2565, 2566, 2567, 2568, 2570, 2571, 2572, 2573, 2574, 2575, 2576, 2577, 2578,
 2579, 2580, 2581, 2582, 2583, 2584, 2585, 2586, 2587, 2588, 2589, 2590, 2591, 2595, 2596, 2600, 2603, 2604, 2605, 2607, 2610, 2613, 2614, 2615, 2616, 2617, 2619, 2620, 2621, 2624, 2625, 2629, 2631,
 2632, 2633, 2638, 2639, 2640, 2641, 2642, 2643, 2644, 2645, 2646, 2647, 2648, 2649, 2650, 2651, 2652, 2653, 2654, 2655, 2656, 2657, 2658, 2659, 2660, 2661, 2662, 2663, 2664, 2665, 
 2666, 2667, 2668, 2669, 2670, 2671, 2672, 2673, 2674, 2675, 2676, 2677, 2678, 2679, 2680, 2681, 2682, 2683, 2684, 2685, 2686, 2687, 2688, 2689, 2690, 2691, 2692, 2693, 2694, 2695, 2696, 
 2697, 2698, 2699, 2700, 2701, 2702, 2703, 2704, 2705, 2706, 2707, 2708, 2709, 2710, 2711, 2712, 2713, 2714, 2715, 2716, 2717, 2718, 2719, 2720, 2721, 2722, 2723, 2724, 2725, 2726, 
 2727, 2728, 2729, 2730, 2731, 2732, 2733, 2734, 2735, 2736, 2737, 2738, 2739, 2740, 2741, 2742, 2743, 2744, 2745, 2746, 2747, 2748, 2749, 2750, 2751, 2752, 2753, 2754, 2755, 2756, 
 2757, 2758, 2759, 2760, 2761, 2762, 2763, 2764, 2765, 2766, 2767, 2768, 2769, 2773, 2774, 2775, 2776, 2777, 2778, 2779, 2780, 2781, 2782, 2784, 2785, 2786, 2787, 2788, 2789, 2790, 
 2791, 2792, 2793, 2799, 2798, 2800, 2801, 2802, 2806, 2807, 2808, 2810, 2811, 2813, 2814, 2815, 2816, 2817, 2818, 2819, 2820, 2821, 2822, 2823, 2824, 2825, 2826, 2827, 2828, 2829, 2830, 2831, 2832, 2833, 2834, 2836, 2837, 2838, 2841, 2843, 2844, 2847, 2848, 2849, 2850, 2851, 2852, 2853, 2855, 2858, 2859, 2860, 2861, 2862, 2863, 2864, 2866, 2867, 2868, 2869, 2870, 2871, 2872, 2873, 2874, 2875, 2876, 2877, 2878, 2879, 2880, 2881, 2882, 2883, 2884, 2887, 2888, 2889, 2890, 2891, 2892, 2893, 2894, 2896, 2897, 2898, 2899, 2900, 2901, 2902, 2903, 2904, 2905, 2906, 2907, 2908, 2909, 2910, 2911, 2912, 2913, 2914, 2915, 2916, 2917, 2918, 2919, 2920, 2921, 2922, 2923, 2924, 2925, 2926, 2927, 2928, 2929, 2930, 2931, 2932, 2933, 2934, 2935, 2936, 2937, 2942, 2945, 2946, 2947, 2949, 2950, 2953, 2954, 2955, 2956, 2957, 2958, 2959, 2960, 2961, 2962, 2963, 2966, 2967, 2969, 2971, 2972, 2973, 2974, 2975, 2976, 2977, 2978, 2979, 2980, 2981, 2982, 2983, 2984, 2985, 2986, 2987, 2990, 2991, 2993, 2994, 2995, 2996, 2997, 2998, 2999, 3000, 3001, 3002, 3003, 3004, 3006, 3007, 3008, 3009, 3010, 3011, 3012, 3013, 3014, 3015, 3016, 3017, 3018, 3019, 3020);

/*merge skills*/

/*Web design*/
UPDATE IGNORE users_skills   SET skill_id = 1993 WHERE skill_id IN (1103, 2856);
UPDATE IGNORE fr_jobs_skills SET skill_id = 1993 WHERE skill_id IN (1103, 2856);
DELETE FROM skills_and_subcategories WHERE id IN                   (1103, 2856);
DELETE FROM users_skills WHERE   skill_id IN                       (1103, 2856);
DELETE FROM fr_jobs_skills WHERE skill_id IN                       (1103, 2856);

/*Logo design*/
UPDATE IGNORE users_skills   SET skill_id = 1986 WHERE skill_id IN (1159, 1233, 2592, 3021);
UPDATE IGNORE fr_jobs_skills SET skill_id = 1986 WHERE skill_id IN (1159, 1233, 2592, 3021);
DELETE FROM skills_and_subcategories WHERE id IN                   (1159, 1233, 2592, 3021);
DELETE FROM users_skills WHERE   skill_id IN                       (1159, 1233, 2592, 3021);
DELETE FROM fr_jobs_skills WHERE skill_id IN                       (1159, 1233, 2592, 3021);

/*Graphic design*/
UPDATE IGNORE users_skills   SET skill_id = 1983 WHERE skill_id IN (1523, 1685, 2234, 2593, 2797, 2886, 2989);
UPDATE IGNORE fr_jobs_skills SET skill_id = 1983 WHERE skill_id IN (1523, 1685, 2234, 2593, 2797, 2886, 2989);
DELETE FROM skills_and_subcategories WHERE id IN                   (1523, 1685, 2234, 2593, 2797, 2886, 2989);
DELETE FROM users_skills WHERE   skill_id IN                       (1523, 1685, 2234, 2593, 2797, 2886, 2989);
DELETE FROM fr_jobs_skills WHERE skill_id IN                       (1523, 1685, 2234, 2593, 2797, 2886, 2989);

/*Photoshop*/
UPDATE IGNORE users_skills   SET skill_id = 42 WHERE skill_id IN (1855, 2608, 2618, 2796, 2840);
UPDATE IGNORE fr_jobs_skills SET skill_id = 42 WHERE skill_id IN (1855, 2608, 2618, 2796, 2840);
DELETE FROM skills_and_subcategories WHERE id IN                   (1855, 2608, 2618, 2796, 2840);
DELETE FROM users_skills WHERE   skill_id IN                       (1855, 2608, 2618, 2796, 2840);
DELETE FROM fr_jobs_skills WHERE skill_id IN                       (1855, 2608, 2618, 2796, 2840);

/*cartoons and characters*/
UPDATE IGNORE users_skills   SET skill_id = 1979 WHERE skill_id IN (2158);
UPDATE IGNORE fr_jobs_skills SET skill_id = 1979 WHERE skill_id IN (2158);
DELETE FROM skills_and_subcategories WHERE id IN                   (2158);
DELETE FROM users_skills WHERE   skill_id IN                       (2158);
DELETE FROM fr_jobs_skills WHERE skill_id IN                       (1855);

/*page formatting & layout*/
UPDATE IGNORE users_skills   SET skill_id = 1290 WHERE skill_id IN (2594, 2835);
UPDATE IGNORE fr_jobs_skills SET skill_id = 1290 WHERE skill_id IN (2594, 2835);
DELETE FROM skills_and_subcategories WHERE id IN                   (2594, 2835);
DELETE FROM users_skills WHERE   skill_id IN                       (2594, 2835);
DELETE FROM fr_jobs_skills WHERE skill_id IN                       (2594, 2835);

/*illustration*/
UPDATE IGNORE users_skills   SET skill_id = 1984 WHERE skill_id IN (2598, 2599);
UPDATE IGNORE fr_jobs_skills SET skill_id = 1984 WHERE skill_id IN (2598, 2599);
DELETE FROM skills_and_subcategories WHERE id IN                   (2598, 2599);
DELETE FROM users_skills WHERE   skill_id IN                       (2598, 2599);
DELETE FROM fr_jobs_skills WHERE skill_id IN                       (2598, 2599);

/*print design*/
UPDATE IGNORE users_skills   SET skill_id = 1990 WHERE skill_id IN (2602, 2635, 2795);
UPDATE IGNORE fr_jobs_skills SET skill_id = 1990 WHERE skill_id IN (2602, 2635, 2795);
DELETE FROM skills_and_subcategories WHERE id IN                   (2602, 2635, 2795);
DELETE FROM users_skills WHERE   skill_id IN                       (2602, 2635, 2795);
DELETE FROM fr_jobs_skills WHERE skill_id IN                       (2602, 2635, 2795);

/*stationery design*/
UPDATE IGNORE users_skills   SET skill_id = 1991 WHERE skill_id IN (2606);
UPDATE IGNORE fr_jobs_skills SET skill_id = 1991 WHERE skill_id IN (2606);
DELETE FROM skills_and_subcategories WHERE id IN                   (2606);
DELETE FROM users_skills WHERE   skill_id IN                       (2606);
DELETE FROM fr_jobs_skills WHERE skill_id IN                       (2606);

/*book cover design*/
UPDATE IGNORE users_skills   SET skill_id = 1988 WHERE skill_id IN (2612);
UPDATE IGNORE fr_jobs_skills SET skill_id = 1988 WHERE skill_id IN (2612);
DELETE FROM skills_and_subcategories WHERE id IN                   (2612);
DELETE FROM users_skills WHERE   skill_id IN                       (2612);
DELETE FROM fr_jobs_skills WHERE skill_id IN                       (2612);

/*adobe illustator*/
UPDATE IGNORE users_skills   SET skill_id = 43 WHERE skill_id IN (2623, 2839);
UPDATE IGNORE fr_jobs_skills SET skill_id = 43 WHERE skill_id IN (2623, 2839);
DELETE FROM skills_and_subcategories WHERE id IN                   (2623, 2839);
DELETE FROM users_skills WHERE   skill_id IN                       (2623, 2839);
DELETE FROM fr_jobs_skills WHERE skill_id IN                       (2623, 2839);

/*packaging design*/
UPDATE IGNORE users_skills   SET skill_id = 1985 WHERE skill_id IN (2626);
UPDATE IGNORE fr_jobs_skills SET skill_id = 1985 WHERE skill_id IN (2626);
DELETE FROM skills_and_subcategories WHERE id IN                   (2626);
DELETE FROM users_skills WHERE   skill_id IN                       (2626);
DELETE FROM fr_jobs_skills WHERE skill_id IN                       (2626);

/*adobe indesign*/
UPDATE IGNORE users_skills   SET skill_id = 131 WHERE skill_id IN (2627);
UPDATE IGNORE fr_jobs_skills SET skill_id = 131 WHERE skill_id IN (2627);
DELETE FROM skills_and_subcategories WHERE id IN                   (2627);
DELETE FROM users_skills WHERE   skill_id IN                       (2627);
DELETE FROM fr_jobs_skills WHERE skill_id IN                       (2627);

/*banner ad design*/
UPDATE IGNORE users_skills   SET skill_id = 1977 WHERE skill_id IN (2630);
UPDATE IGNORE fr_jobs_skills SET skill_id = 1977 WHERE skill_id IN (2630);
DELETE FROM skills_and_subcategories WHERE id IN                   (2630);
DELETE FROM users_skills WHERE   skill_id IN                       (2630);
DELETE FROM fr_jobs_skills WHERE skill_id IN                       (2630);

/*fasion design*/
UPDATE IGNORE users_skills   SET skill_id = 740 WHERE skill_id IN (2770, 2771, 2794);
UPDATE IGNORE fr_jobs_skills SET skill_id = 740 WHERE skill_id IN (2770, 2771, 2794);
DELETE FROM skills_and_subcategories WHERE id IN                   (2770, 2771, 2794);
DELETE FROM users_skills WHERE   skill_id IN                       (2770, 2771, 2794);
DELETE FROM fr_jobs_skills WHERE skill_id IN                       (2770, 2771, 2794);

/*drawing and sketching*/
UPDATE IGNORE users_skills   SET skill_id = 196 WHERE skill_id IN (2772, 2943);
UPDATE IGNORE fr_jobs_skills SET skill_id = 196 WHERE skill_id IN (2772, 2943);
DELETE FROM skills_and_subcategories WHERE id IN                   (2772, 2943);
DELETE FROM users_skills WHERE   skill_id IN                       (2772, 2943);
DELETE FROM fr_jobs_skills WHERE skill_id IN                       (2772, 2943);

/*Brochure Design*/
UPDATE IGNORE users_skills   SET skill_id = 1978 WHERE skill_id IN (2842, 2845, 2965);
UPDATE IGNORE fr_jobs_skills SET skill_id = 1978 WHERE skill_id IN (2842, 2845, 2965);
DELETE FROM skills_and_subcategories WHERE id IN                               (2842, 2845, 2965);
DELETE FROM users_skills WHERE   skill_id IN                                   (2842, 2845, 2965);
DELETE FROM fr_jobs_skills WHERE skill_id IN                                   (2842, 2845, 2965);

/*User Interface Design*/
UPDATE IGNORE users_skills   SET skill_id = 1992 WHERE skill_id IN (2895, 2970);
UPDATE IGNORE fr_jobs_skills SET skill_id = 1992 WHERE skill_id IN (2895, 2970);
DELETE FROM skills_and_subcategories WHERE id IN                               (2895, 2970);
DELETE FROM users_skills WHERE   skill_id IN                                   (2895, 2970);
DELETE FROM fr_jobs_skills WHERE skill_id IN                                   (2895, 2970);

/*Business Card Design*/
UPDATE IGNORE users_skills   SET skill_id = 1788 WHERE skill_id = 2846;
UPDATE IGNORE fr_jobs_skills SET skill_id = 1788 WHERE skill_id = 2846;
DELETE FROM skills_and_subcategories WHERE id =                               2846;
DELETE FROM users_skills WHERE   skill_id =                                   2846;
DELETE FROM fr_jobs_skills WHERE skill_id =                                   2846;

/*CorelDraw*/
UPDATE IGNORE users_skills   SET skill_id = 161 WHERE skill_id = 2865;
UPDATE IGNORE fr_jobs_skills SET skill_id = 161 WHERE skill_id = 2865;
DELETE FROM skills_and_subcategories WHERE id =                               2865;
DELETE FROM users_skills WHERE   skill_id =                                   2865;
DELETE FROM fr_jobs_skills WHERE skill_id =                                   2865;

/*rename*/
UPDATE skills_and_subcategories SET NAME = "3D Visualization" WHERE id = 2938;