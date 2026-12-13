<?php
if (!defined('ABSPATH')) {
    exit;
}

function supercraft_apply_attrs($element) {
    if (!supercraft_is_validated()) {
        return;
    }
    $settings = method_exists($element, 'get_settings') ? $element->get_settings() : $element->get_settings_for_display();
    if (empty($settings) && method_exists($element, 'get_data')) {
        $data = $element->get_data();
        if (!empty($data['settings']) && is_array($data['settings'])) {
            $settings = $data['settings'];
        }
    }
    $cat = $settings['supercraft_anim_category'] ?? '';

    $classes = [];
    $styles = [];
    $data_attrs = [];

    if (!empty($settings['supercraft_preview_play'])) {
        $data_attrs['data-supercraft-preview-play'] = 'yes';
    }
    if ($cat === 'scroll-transform' && ($settings['supercraft_scroll_preset'] ?? '') === 'custom') {
        if (!empty($settings['supercraft_preview_state'])) {
            $data_attrs['data-preview-state'] = $settings['supercraft_preview_state'];
        }
    }

    if ($cat) {
    switch ($cat) {
        case 'scroll-transform':
            $isScrub = !empty($settings['supercraft_scroll_scrub']);
            $classes[] = $isScrub ? 'scroll-transform-scrub' : 'scroll-transform';
            $preset = $settings['supercraft_scroll_preset'] ?? 'fade-up';
            if (in_array($preset, ['scroll-zoom-bg-in', 'scroll-zoom-bg-out'], true)) {
                $classes[] = 'supercraft-scroll-zoom-bg';
            }
            if ($preset && $preset !== 'custom') {
                $classes[] = $preset;
                $presetMap = [
                    'fade-left' => [
                        '--transform-start-x' => '-100px',
                        '--transform-end-x' => '0px',
                        '--transform-end-opacity' => '1',
                    ],
                    'fade-right' => [
                        '--transform-start-x' => '100px',
                        '--transform-end-x' => '0px',
                        '--transform-end-opacity' => '1',
                    ],
                    'fade-up' => [
                        '--transform-start-y' => '50px',
                        '--transform-end-y' => '0px',
                        '--transform-end-opacity' => '1',
                    ],
                    'fade-down' => [
                        '--transform-start-y' => '-50px',
                        '--transform-end-y' => '0px',
                        '--transform-end-opacity' => '1',
                    ],
                    'zoom-in' => [
                        '--transform-start-scale' => '0.8',
                        '--transform-end-scale' => '1',
                        '--transform-start-opacity' => '0',
                        '--transform-end-opacity' => '1',
                    ],
                    'zoom-out' => [
                        '--transform-start-scale' => '1.2',
                        '--transform-end-scale' => '1',
                        '--transform-start-opacity' => '0',
                        '--transform-end-opacity' => '1',
                    ],
                    'blur-fade' => [
                        '--transform-start-blur' => '20px',
                        '--transform-end-blur' => '0px',
                        '--transform-start-opacity' => '0',
                        '--transform-end-opacity' => '1',
                    ],
                    'blur-fade-left' => [
                        '--transform-start-x' => '-100px',
                        '--transform-end-x' => '0px',
                        '--transform-start-blur' => '20px',
                        '--transform-end-blur' => '0px',
                        '--transform-start-opacity' => '0',
                        '--transform-end-opacity' => '1',
                    ],
                    'blur-fade-right' => [
                        '--transform-start-x' => '100px',
                        '--transform-end-x' => '0px',
                        '--transform-start-blur' => '20px',
                        '--transform-end-blur' => '0px',
                        '--transform-start-opacity' => '0',
                        '--transform-end-opacity' => '1',
                    ],
                    'blur-fade-up' => [
                        '--transform-start-y' => '50px',
                        '--transform-end-y' => '0px',
                        '--transform-start-blur' => '20px',
                        '--transform-end-blur' => '0px',
                        '--transform-start-opacity' => '0',
                        '--transform-end-opacity' => '1',
                    ],
                    'blur-fade-down' => [
                        '--transform-start-y' => '-50px',
                        '--transform-end-y' => '0px',
                        '--transform-start-blur' => '20px',
                        '--transform-end-blur' => '0px',
                        '--transform-start-opacity' => '0',
                        '--transform-end-opacity' => '1',
                    ],
                    'blur-zoom-in' => [
                        '--transform-start-scale' => '0.8',
                        '--transform-end-scale' => '1',
                        '--transform-start-blur' => '15px',
                        '--transform-end-blur' => '0px',
                        '--transform-start-opacity' => '0',
                        '--transform-end-opacity' => '1',
                    ],
                    'blur-zoom-out' => [
                        '--transform-start-scale' => '1.2',
                        '--transform-end-scale' => '1',
                        '--transform-start-blur' => '15px',
                        '--transform-end-blur' => '0px',
                        '--transform-start-opacity' => '0',
                        '--transform-end-opacity' => '1',
                    ],
                    'fade' => [
                        '--transform-start-opacity' => '0',
                        '--transform-end-opacity' => '1',
                    ],
                ];
                if (isset($presetMap[$preset])) {
                    foreach ($presetMap[$preset] as $var => $val) {
                        $styles[] = $var . ':' . $val;
                    }
                }
                if ($isScrub) {
                    if (!empty($settings['supercraft_scrub_start'])) {
                        $styles[] = '--transform-scroll-start:' . esc_attr($settings['supercraft_scrub_start']);
                    }
                    if (!empty($settings['supercraft_scrub_end'])) {
                        $styles[] = '--transform-scroll-end:' . esc_attr($settings['supercraft_scrub_end']);
                    }
                    if (!empty($settings['supercraft_scrub_ease'])) {
                        $styles[] = '--transform-ease:' . esc_attr($settings['supercraft_scrub_ease']);
                    }
                    if (!empty($settings['supercraft_scrub_forward'])) {
                        $data_attrs['data-transform-forward-only'] = 'true';
                    }
                } else {
                    if (!empty($settings['supercraft_trigger'])) {
                        $styles[] = '--transform-trigger:' . esc_attr($settings['supercraft_trigger']);
                    }
                    if ($settings['supercraft_preset_duration'] !== '' && $settings['supercraft_preset_duration'] !== null) {
                        $styles[] = '--transform-duration:' . esc_attr($settings['supercraft_preset_duration']) . 's';
                    }
                    if ($settings['supercraft_delay'] !== '' && $settings['supercraft_delay'] !== null) {
                        $styles[] = '--transform-delay:' . esc_attr($settings['supercraft_delay']) . 's';
                    }
                    if (!empty($settings['supercraft_ease'])) {
                        $styles[] = '--transform-ease:' . esc_attr($settings['supercraft_ease']);
                    }
                }
            } else {
                $map = [
                    'supercraft_ct_start_x' => '--transform-start-x',
                    'supercraft_ct_start_y' => '--transform-start-y',
                    'supercraft_ct_start_rotate' => '--transform-start-rotate',
                    'supercraft_ct_start_scale' => '--transform-start-scale',
                    'supercraft_ct_start_opacity' => '--transform-start-opacity',
                    'supercraft_ct_start_blur' => '--transform-start-blur',
                    'supercraft_ct_end_x' => '--transform-end-x',
                    'supercraft_ct_end_y' => '--transform-end-y',
                    'supercraft_ct_end_rotate' => '--transform-end-rotate',
                    'supercraft_ct_end_scale' => '--transform-end-scale',
                    'supercraft_ct_end_opacity' => '--transform-end-opacity',
                    'supercraft_ct_end_blur' => '--transform-end-blur',
                    'supercraft_ct_duration' => '--transform-duration',
                    'supercraft_ct_delay' => '--transform-delay',
                    'supercraft_ct_ease' => '--transform-ease',
                    'supercraft_ct_trigger' => '--transform-trigger',
                ];
                foreach ($map as $key => $var) {
                    if ($settings[$key] !== '' && $settings[$key] !== null) {
                        $val = $settings[$key];
                        if (strpos($key, 'delay') !== false || strpos($key, 'duration') !== false) {
                            $val .= 's';
                        } elseif (strpos($key, 'rotate') !== false) {
                            $val .= 'deg';
                        } elseif (strpos($key, 'blur') !== false) {
                            $val .= 'px';
                        } elseif (strpos($key, '_x') !== false || strpos($key, '_y') !== false) {
                            $val .= 'px';
                        }
                        if ($isScrub) {
                            if (strpos($key, 'duration') !== false || strpos($key, 'delay') !== false || strpos($key, 'trigger') !== false) {
                                continue;
                            }
                        }
                        $styles[] = $var . ':' . esc_attr($val);
                    }
                }
                if (!isset($settings['supercraft_ct_start_opacity']) || $settings['supercraft_ct_start_opacity'] === '' || $settings['supercraft_ct_start_opacity'] === null) {
                    $styles[] = '--transform-start-opacity:1';
                }
                if ($isScrub) {
                    if (!empty($settings['supercraft_scrub_start'])) {
                        $styles[] = '--transform-scroll-start:' . esc_attr($settings['supercraft_scrub_start']);
                    }
                    if (!empty($settings['supercraft_scrub_end'])) {
                        $styles[] = '--transform-scroll-end:' . esc_attr($settings['supercraft_scrub_end']);
                    }
                    if (!empty($settings['supercraft_scrub_ease'])) {
                        $styles[] = '--transform-ease:' . esc_attr($settings['supercraft_scrub_ease']);
                    }
                    if (!empty($settings['supercraft_scrub_forward'])) {
                        $data_attrs['data-transform-forward-only'] = 'true';
                    }
                }
            }
            break;

        case 'split-text':
            $mode = $settings['supercraft_split_mode'] ?? 'chars';
            $variant = $mode === 'words'
                ? ($settings['supercraft_split_variant_word'] ?? ($settings['supercraft_split_variant'] ?? 'fade-x'))
                : ($settings['supercraft_split_variant_char'] ?? ($settings['supercraft_split_variant'] ?? 'fade-x'));
            $preset = $settings['supercraft_split_preset'] ?? 'medium';
            $isScrubSplit = !empty($settings['supercraft_split_scrub']);
            if ($preset !== 'custom') {
                $isWord = ($mode === 'words');
                $offsetDefault = $preset === 'light' ? 15 : ($preset === 'dramatic' ? 50 : 30);
                $staggerDefault = $isWord
                    ? ($preset === 'light' ? 0.06 : ($preset === 'dramatic' ? 0.12 : 0.1))
                    : ($preset === 'light' ? 0.04 : ($preset === 'dramatic' ? 0.08 : 0.05));
                $durationDefault = $preset === 'light' ? 1.0 : ($preset === 'dramatic' ? 1.8 : 1.5);
                $isBlurVariant = ($variant === 'fade-blur');
                $isOffsetY = ($variant === 'fade-y' || $variant === 'fade-blur' || $variant === 'mask-up');
                $isMaskUp = ($variant === 'mask-up');
                
                if ($isMaskUp) {
                    $offsetDefault = '110%';
                }
                
                $blurDefault = $isBlurVariant
                    ? ($preset === 'light' ? 10 : ($preset === 'dramatic' ? 20 : 15))
                    : null;
                $styles[] = ($isWord ? '--word-offset-x' : '--char-offset-x') . ':' . ($isMaskUp ? '0px' : $offsetDefault . 'px');
                $styles[] = ($isWord ? '--word-offset-y' : '--char-offset-y') . ':' . ($isOffsetY ? ($isMaskUp ? '110%' : $offsetDefault . 'px') : '0px');
                $styles[] = ($isWord ? '--word-stagger' : '--char-stagger') . ':' . $staggerDefault . 's';
                $styles[] = ($isWord ? '--word-duration' : '--char-duration') . ':' . $durationDefault . 's';
                $styles[] = ($isWord ? '--word-opacity-start' : '--char-opacity-start') . ':' . ($isMaskUp ? '1' : '0');
                if ($blurDefault !== null) {
                    $styles[] = ($isWord ? '--word-blur-start' : '--char-blur-start') . ':' . $blurDefault . 'px';
                }
                if ($isScrubSplit) {
                    $styles[] = ($isWord ? '--word-scroll-start' : '--char-scroll-start') . ':' . (!empty($settings['supercraft_split_scroll_start']) ? esc_attr($settings['supercraft_split_scroll_start']) : 'top 85%');
                    $styles[] = ($isWord ? '--word-scroll-end' : '--char-scroll-end') . ':' . (!empty($settings['supercraft_split_scroll_end']) ? esc_attr($settings['supercraft_split_scroll_end']) : 'top 40%');
                    if (!empty($settings['supercraft_split_forward'])) {
                        $data_attrs['data-split-forward-only'] = 'true';
                    }
                } else {
                    if (isset($settings['supercraft_split_delay']) && $settings['supercraft_split_delay'] !== '') {
                        $styles[] = '--animation-delay:' . esc_attr($settings['supercraft_split_delay']) . 's';
                    }
                }
            }
            if ($mode === 'words') {
                if ($variant === 'mask-up') {
                    $classes[] = $isScrubSplit ? 'split-text-word-mask-up-scroll' : 'split-text-word-mask-up';
                } elseif ($variant === 'fade-y') {
                    $classes[] = $isScrubSplit ? 'split-text-word-fade-y-scroll' : 'split-text-word-fade-y';
                } elseif ($variant === 'fade-blur') {
                    $classes[] = $isScrubSplit ? 'split-text-word-fade-y-blur-scroll' : 'split-text-word-fade-y-blur';
                } else {
                    $classes[] = $isScrubSplit ? 'split-text-word-fade-scroll' : 'split-text-word-fade';
                }
            } else {
                if ($variant === 'mask-up') {
                    $classes[] = $isScrubSplit ? 'split-text-char-mask-up-scroll' : 'split-text-char-mask-up';
                } elseif ($variant === 'fade-y') {
                    $classes[] = $isScrubSplit ? 'split-text-char-fade-y-scroll' : 'split-text-char-fade-y';
                } elseif ($variant === 'fade-blur') {
                    $classes[] = $isScrubSplit ? 'split-text-char-fade-y-blur-scroll' : 'split-text-char-fade-y-blur';
                } else {
                    $classes[] = $isScrubSplit ? 'split-text-char-fade-scroll' : 'split-text-char-fade';
                }
            }
            if ($preset === 'custom') {
                $map = [
                    'supercraft_split_offset_x' => $mode === 'words' ? '--word-offset-x' : '--char-offset-x',
                    'supercraft_split_offset_y' => $mode === 'words' ? '--word-offset-y' : '--char-offset-y',
                    'supercraft_split_stagger' => $mode === 'words' ? '--word-stagger' : '--char-stagger',
                    'supercraft_split_duration' => $mode === 'words' ? '--word-duration' : '--char-duration',
                    'supercraft_split_opacity_start' => $mode === 'words' ? '--word-opacity-start' : '--char-opacity-start',
                    'supercraft_split_blur_start' => $mode === 'words' ? '--word-blur-start' : '--char-blur-start',
                ];
                foreach ($map as $key => $var) {
                    if ($settings[$key] !== '' && $settings[$key] !== null) {
                        $val = $settings[$key];
                        if (strpos($key, 'stagger') !== false || strpos($key, 'duration') !== false) {
                            $val .= 's';
                        } elseif (strpos($key, 'offset') !== false || strpos($key, 'blur') !== false) {
                            $val .= 'px';
                        }
                        $styles[] = $var . ':' . esc_attr($val);
                    }
                }
                if (!empty($settings['supercraft_split_ease'])) {
                    $styles[] = ($mode === 'words' ? '--word-ease:' : '--char-ease:') . esc_attr($settings['supercraft_split_ease']);
                }
                if ($isScrubSplit) {
                    $styles[] = ($mode === 'words' ? '--word-scroll-start' : '--char-scroll-start') . ':' . (!empty($settings['supercraft_split_scroll_start']) ? esc_attr($settings['supercraft_split_scroll_start']) : 'top 85%');
                    $styles[] = ($mode === 'words' ? '--word-scroll-end' : '--char-scroll-end') . ':' . (!empty($settings['supercraft_split_scroll_end']) ? esc_attr($settings['supercraft_split_scroll_end']) : 'top 40%');
                    if (!empty($settings['supercraft_split_forward'])) {
                        $data_attrs['data-split-forward-only'] = 'true';
                    }
                } else {
                    if (isset($settings['supercraft_split_delay']) && $settings['supercraft_split_delay'] !== '') {
                        $styles[] = '--animation-delay:' . esc_attr($settings['supercraft_split_delay']) . 's';
                    }
                }
            }
            break;

        case 'image-reveal':
            $classes[] = 'image-reveal';
            $dir = $settings['supercraft_image_preset'] ?? 'left';
            if ($dir === 'custom') {
                $dir = $settings['supercraft_image_direction'] ?? 'left';
            }
            $classes[] = 'image-reveal-' . $dir;
            if ($settings['supercraft_image_duration'] !== '' && $settings['supercraft_image_duration'] !== null) {
                $styles[] = '--reveal-duration:' . esc_attr($settings['supercraft_image_duration']) . 's';
            }
            if ($settings['supercraft_image_delay'] !== '' && $settings['supercraft_image_delay'] !== null) {
                $styles[] = '--reveal-delay:' . esc_attr($settings['supercraft_image_delay']) . 's';
            }
            if (!empty($settings['supercraft_image_ease'])) {
                $styles[] = '--reveal-ease:' . esc_attr($settings['supercraft_image_ease']);
            }
            if (!empty($settings['supercraft_image_trigger'])) {
                $styles[] = '--reveal-trigger:' . esc_attr($settings['supercraft_image_trigger']);
            }
            if ($settings['supercraft_image_scale'] !== '' && $settings['supercraft_image_scale'] !== null) {
                $styles[] = '--reveal-image-scale:' . esc_attr($settings['supercraft_image_scale']);
            }
            if (!empty($settings['supercraft_image_color1'])) {
                $styles[] = '--ir-color1:' . supercraft_get_elementor_global_color_var($settings['supercraft_image_color1']);
            }
            if (!empty($settings['supercraft_image_color2'])) {
                $styles[] = '--ir-color2:' . supercraft_get_elementor_global_color_var($settings['supercraft_image_color2']);
            }
            break;

        case 'container-reveal':
            $isContainerScrub = !empty($settings['supercraft_container_scrub']);
            $classes[] = $isContainerScrub ? 'container-reveal-scroll' : 'container-reveal';
            $dir = $settings['supercraft_container_preset'] ?? 'center';
            if ($dir === 'custom') {
                $dir = $settings['supercraft_container_direction'] ?? 'center';
            }
            $classes[] = 'container-reveal-' . $dir;
            if ($dir === 'block-curtain') {
                if (!empty($settings['supercraft_container_block_color'])) {
                    $styles[] = '--cr-block-color:' . supercraft_get_elementor_global_color_var($settings['supercraft_container_block_color']);
                }
                if (!empty($settings['supercraft_container_block_count'])) {
                    $data_attrs['data-container-block-count'] = esc_attr($settings['supercraft_container_block_count']);
                }
                if (!empty($settings['supercraft_container_block_direction'])) {
                    $data_attrs['data-container-block-direction'] = esc_attr($settings['supercraft_container_block_direction']);
                    $styles[] = '--cr-block-direction:' . esc_attr($settings['supercraft_container_block_direction']);
                }
            }
            if (!empty($settings['supercraft_container_block_bg_effect'])) {
                $data_attrs['data-container-bg-effect'] = esc_attr($settings['supercraft_container_block_bg_effect']);
                $styles[] = '--cr-bg-effect:' . esc_attr($settings['supercraft_container_block_bg_effect']);
            }
            if ($settings['supercraft_container_duration'] !== '' && $settings['supercraft_container_duration'] !== null) {
                $styles[] = '--reveal-duration:' . esc_attr($settings['supercraft_container_duration']) . 's';
            }
            if ($settings['supercraft_container_delay'] !== '' && $settings['supercraft_container_delay'] !== null) {
                $styles[] = '--animation-delay:' . esc_attr($settings['supercraft_container_delay']) . 's';
            }
            if (!empty($settings['supercraft_container_ease'])) {
                $styles[] = '--reveal-ease:' . esc_attr($settings['supercraft_container_ease']);
            }
            if ($isContainerScrub) {
                if (!empty($settings['supercraft_container_scroll_start'])) {
                    $styles[] = '--reveal-scroll-start:' . esc_attr($settings['supercraft_container_scroll_start']);
                }
                if (!empty($settings['supercraft_container_scroll_end'])) {
                    $styles[] = '--reveal-scroll-end:' . esc_attr($settings['supercraft_container_scroll_end']);
                }
                if (!empty($settings['supercraft_container_forward'])) {
                    $data_attrs['data-reveal-forward-only'] = 'true';
                }
            } else {
                if (!empty($settings['supercraft_container_trigger'])) {
                    $styles[] = '--reveal-trigger:' . esc_attr($settings['supercraft_container_trigger']);
                }
            }
            break;

        case 'video-gsap':
            $classes[] = 'video-gsap-init';
            $preset = $settings['supercraft_video_preset'] ?? 'scroll-scrub';
            if ($preset === 'scroll-scrub') {
                $classes[] = 'video-gsap-scroll-scrub';
            } elseif ($preset === 'horizontal-scrub') {
                $classes[] = 'video-gsap-horizontal-scrub';
            }
            if (!empty($settings['supercraft_video_scroll_start'])) {
                $data_attrs['data-video-scroll-start'] = esc_attr($settings['supercraft_video_scroll_start']);
            }
            if (!empty($settings['supercraft_video_scroll_end'])) {
                $data_attrs['data-video-scroll-end'] = esc_attr($settings['supercraft_video_scroll_end']);
            }
            if (isset($settings['supercraft_video_default_frame']) && $settings['supercraft_video_default_frame'] !== '') {
                $data_attrs['data-video-default-frame'] = esc_attr($settings['supercraft_video_default_frame']);
            }
            if (isset($settings['supercraft_video_start_frame']) && $settings['supercraft_video_start_frame'] !== '') {
                $data_attrs['data-video-start-frame'] = esc_attr($settings['supercraft_video_start_frame']);
            }
            if (isset($settings['supercraft_video_intro_duration']) && $settings['supercraft_video_intro_duration'] !== '') {
                $data_attrs['data-video-intro-duration'] = esc_attr($settings['supercraft_video_intro_duration']);
            }
            if ($settings['supercraft_video_fetch_delay'] !== '' && $settings['supercraft_video_fetch_delay'] !== null) {
                $data_attrs['data-video-fetch-delay'] = esc_attr($settings['supercraft_video_fetch_delay']);
            }
            if ($settings['supercraft_video_scrub_smoothing'] !== '' && $settings['supercraft_video_scrub_smoothing'] !== null) {
                $data_attrs['data-video-scrub-smoothing'] = esc_attr($settings['supercraft_video_scrub_smoothing']);
            }
            break;

        case 'scroll-fill-text':
            $fillPreset = $settings['supercraft_fill_preset'] ?? 'color-fill';
            $unitPresets = ['word-fade', 'blur-in', 'rise-mask', 'letter-fade'];
            $classes[] = 'scroll-fill-text';

            if (in_array($fillPreset, $unitPresets, true)) {
                $classes[] = 'scroll-fill-unit-reveal';
                $classes[] = 'scroll-fill-' . $fillPreset;
                $data_attrs['data-scroll-fill-preset'] = esc_attr($fillPreset);

                $unitAttrMap = [
                    'supercraft_fill_start_vh' => 'data-scroll-fill-start-vh',
                    'supercraft_fill_scroll_span' => 'data-scroll-fill-scroll-span',
                    'supercraft_fill_smoothing' => 'data-scroll-fill-smoothing',
                    'supercraft_fill_spread' => 'data-scroll-fill-spread',
                ];
                foreach ($unitAttrMap as $settingKey => $attrName) {
                    if (isset($settings[$settingKey]) && $settings[$settingKey] !== '' && $settings[$settingKey] !== null) {
                        $data_attrs[$attrName] = esc_attr($settings[$settingKey]);
                    }
                }
            } else {
                $data_attrs['data-scroll-fill-preset'] = 'color-fill';
                if (!empty($settings['supercraft_fill_start'])) {
                    $styles[] = '--scroll-fill-start:' . esc_attr($settings['supercraft_fill_start']);
                    $data_attrs['data-scroll-fill-start'] = esc_attr($settings['supercraft_fill_start']);
                }
                if (!empty($settings['supercraft_fill_end'])) {
                    $styles[] = '--scroll-fill-end:' . esc_attr($settings['supercraft_fill_end']);
                    $data_attrs['data-scroll-fill-end'] = esc_attr($settings['supercraft_fill_end']);
                }
                $baseColor = '';
                if (!empty($settings['supercraft_fill_base'])) {
                    $baseColor = supercraft_normalize_color($settings['supercraft_fill_base']);
                }
                if (empty($baseColor) && !empty($settings['__globals__']['supercraft_fill_base'])) {
                    $baseColor = supercraft_global_css_var($settings['__globals__']['supercraft_fill_base']);
                }
                if (!empty($baseColor)) {
                    $styles[] = '--scroll-fill-base:' . esc_attr($baseColor);
                    $data_attrs['data-scroll-fill-base'] = esc_attr($baseColor);
                }
                if (!empty($settings['supercraft_fill_line'])) {
                    $data_attrs['data-scroll-fill-line'] = 'yes';
                }
            }

            if (!empty($settings['supercraft_fill_forward'])) {
                $data_attrs['data-scroll-fill-forward-only'] = 'true';
            }
            break;

        case 'text-reveal':
            $classes[] = 'text-reveal';
            $preset = $settings['supercraft_text_reveal_preset'] ?? 'envelope';
            $classes[] = 'text-reveal-' . $preset;

            $color1 = supercraft_normalize_color($settings['supercraft_text_reveal_color1'] ?? '');
            if (empty($color1) && !empty($settings['__globals__']['supercraft_text_reveal_color1'])) {
                $color1 = supercraft_global_css_var($settings['__globals__']['supercraft_text_reveal_color1']);
            }
            if (!empty($color1)) {
                $styles[] = '--tr-color1:' . esc_attr($color1);
            }

            $color2 = supercraft_normalize_color($settings['supercraft_text_reveal_color2'] ?? '');
            if (empty($color2) && !empty($settings['__globals__']['supercraft_text_reveal_color2'])) {
                $color2 = supercraft_global_css_var($settings['__globals__']['supercraft_text_reveal_color2']);
            }
            if (!empty($color2)) {
                $styles[] = '--tr-color2:' . esc_attr($color2);
            }

            if ($settings['supercraft_text_reveal_duration'] !== '' && $settings['supercraft_text_reveal_duration'] !== null) {
                $styles[] = '--tr-duration:' . esc_attr($settings['supercraft_text_reveal_duration']) . 's';
            }
            if ($settings['supercraft_text_reveal_delay'] !== '' && $settings['supercraft_text_reveal_delay'] !== null) {
                $styles[] = '--animation-delay:' . esc_attr($settings['supercraft_text_reveal_delay']) . 's';
            }
            if (!empty($settings['supercraft_text_reveal_trigger'])) {
                $styles[] = '--tr-trigger:' . esc_attr($settings['supercraft_text_reveal_trigger']);
            }
            if ($settings['supercraft_text_reveal_decoder_duration'] !== '' && $settings['supercraft_text_reveal_decoder_duration'] !== null) {
                $data_attrs['data-tr-decoder-duration'] = esc_attr($settings['supercraft_text_reveal_decoder_duration']);
            }
            if (!empty($settings['supercraft_text_reveal_loop'])) {
                $data_attrs['data-tr-loop'] = 'true';
            }
            break;

        case 'scroll-bg-color':
            $classes[] = 'scroll-bg-color';
            $isScrub = !empty($settings['supercraft_bg_color_scrub']);
            $data_attrs['data-bg-color-scrub'] = $isScrub ? 'yes' : 'no';

            $targetColor = '';
            if (!empty($settings['supercraft_bg_color_target'])) {
                $targetColor = supercraft_normalize_color($settings['supercraft_bg_color_target']);
            }
            if (empty($targetColor) && !empty($settings['__globals__']['supercraft_bg_color_target'])) {
                $targetColor = supercraft_global_css_var($settings['__globals__']['supercraft_bg_color_target']);
            }
            if (!empty($targetColor)) {
                $data_attrs['data-bg-color-target'] = esc_attr($targetColor);
            }

            if (!empty($settings['supercraft_bg_color_start'])) {
                $data_attrs['data-bg-color-start'] = esc_attr($settings['supercraft_bg_color_start']);
            }

            if ($isScrub) {
                if (!empty($settings['supercraft_bg_color_end'])) {
                    $data_attrs['data-bg-color-end'] = esc_attr($settings['supercraft_bg_color_end']);
                }
                if (!empty($settings['supercraft_bg_color_forward'])) {
                    $data_attrs['data-bg-color-forward'] = 'true';
                }
            } else {
                if ($settings['supercraft_bg_color_duration'] !== '' && $settings['supercraft_bg_color_duration'] !== null) {
                    $data_attrs['data-bg-color-duration'] = esc_attr($settings['supercraft_bg_color_duration']);
                }
                if ($settings['supercraft_bg_color_delay'] !== '' && $settings['supercraft_bg_color_delay'] !== null) {
                    $data_attrs['data-bg-color-delay'] = esc_attr($settings['supercraft_bg_color_delay']);
                }
                if (!empty($settings['supercraft_bg_color_ease'])) {
                    $data_attrs['data-bg-color-ease'] = esc_attr($settings['supercraft_bg_color_ease']);
                }
            }
            break;
    }
    }

    if (!empty($settings['supercraft_section_transition_enabled'])) {
        $classes[] = 'supercraft-section-transition';
        $preset = $settings['supercraft_section_transition_preset'] ?? 'vertical-shutter';
        $data_attrs['data-st-preset'] = esc_attr($preset);
        
        if (!empty($settings['supercraft_section_transition_start'])) {
            $data_attrs['data-st-start'] = esc_attr($settings['supercraft_section_transition_start']);
        }
        if (!empty($settings['supercraft_section_transition_end'])) {
            $data_attrs['data-st-end'] = esc_attr($settings['supercraft_section_transition_end']);
        }
        if ($settings['supercraft_section_transition_scrub'] !== '' && $settings['supercraft_section_transition_scrub'] !== null) {
            $data_attrs['data-st-scrub'] = esc_attr($settings['supercraft_section_transition_scrub']);
        }
        if ($settings['supercraft_section_transition_slats'] !== '' && $settings['supercraft_section_transition_slats'] !== null) {
            $data_attrs['data-st-slats'] = esc_attr($settings['supercraft_section_transition_slats']);
        }
        if (!empty($settings['supercraft_section_transition_fallback_color'])) {
            $data_attrs['data-st-fallback'] = esc_attr($settings['supercraft_section_transition_fallback_color']);
        }
    }

    $named_enabled = !empty($settings['supercraft_named_enabled']);
    $named_label = $settings['supercraft_named_label'] ?? '';
    if ($named_enabled && !empty($named_label)) {
        $named_key = supercraft_slugify($named_label);
        if (!empty($named_key)) {
            $data_attrs['data-supercraft-named'] = 'true';
            $data_attrs['data-supercraft-name'] = $named_label;
            $data_attrs['data-supercraft-key'] = $named_key;
        }
    }

    $advanced_rows = $settings['supercraft_advanced_animations'] ?? [];
    if (!empty($advanced_rows) && is_array($advanced_rows)) {
        $sanitized_rows = [];
        foreach ($advanced_rows as $row) {
            $sanitized = supercraft_sanitize_advanced_row($row);
            if (!empty($sanitized)) {
                $sanitized_rows[] = $sanitized;
            }
        }
        if (!empty($sanitized_rows)) {
            $classes[] = 'supercraft-advanced-host';
            $data_attrs['data-supercraft-advanced'] = wp_json_encode($sanitized_rows);
        }
    }

    if (!empty($classes)) {
        $element->add_render_attribute('_wrapper', 'class', $classes);
    }
    if (!empty($styles)) {
        $element->add_render_attribute('_wrapper', 'style', implode(';', $styles));
    }
    foreach ($data_attrs as $k => $v) {
        $element->add_render_attribute('_wrapper', $k, $v);
    }
}

function supercraft_normalize_color($val) {
    if (is_array($val)) {
        if (!empty($val['color'])) {
            return $val['color'];
        }
        if (!empty($val['value'])) {
            return $val['value'];
        }
    }
    return $val;
}

function supercraft_global_css_var($global) {
    if (empty($global)) {
        return '';
    }
    $raw = preg_replace('/^.*[=:]/', '', $global);
    $raw = preg_replace('/[^a-zA-Z0-9_-]/', '', $raw);
    if (empty($raw)) {
        return '';
    }
    return 'var(--e-global-color-' . $raw . ')';
}

function supercraft_get_elementor_global_color_var($val) {
    if (empty($val)) return '';
    $normalized = supercraft_normalize_color($val);
    if (is_string($normalized) && strpos($normalized, 'globals/colors') !== false) {
        return supercraft_global_css_var($normalized);
    }
    return esc_attr($normalized);
}

function supercraft_slugify($text) {
    if (empty($text)) {
        return '';
    }
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    $text = trim($text, '-');
    return $text;
}

function supercraft_sanitize_advanced_row($row) {
    if (empty($row) || !is_array($row)) {
        return null;
    }
    $sanitized = [];
    if (!empty($row['trigger'])) {
        $sanitized['trigger'] = sanitize_text_field($row['trigger']);
    }
    $trigger = $sanitized['trigger'] ?? '';
    if (in_array($trigger, ['scroll_into_view', 'click']) && !empty($row['animation_type'])) {
        $sanitized['animationType'] = sanitize_text_field($row['animation_type']);
    } elseif (in_array($trigger, ['scroll_into_view', 'click'])) {
        $sanitized['animationType'] = 'scroll-transform';
    }
    if (!empty($row['trigger_element_mode'])) {
        $sanitized['triggerElementMode'] = sanitize_text_field($row['trigger_element_mode']);
    }
    if (!empty($row['trigger_named_element'])) {
        $sanitized['triggerNamed'] = supercraft_slugify($row['trigger_named_element']);
    }
    if (!empty($row['animated_element_mode'])) {
        $sanitized['animatedElementMode'] = sanitize_text_field($row['animated_element_mode']);
    }
    if (!empty($row['animated_named_element'])) {
        $sanitized['animatedNamed'] = supercraft_slugify($row['animated_named_element']);
    }
    if (!empty($row['effect'])) {
        $sanitized['effect'] = sanitize_text_field($row['effect']);
    }
    if ($trigger === 'idle_loop' && !empty($row['idle_effect'])) {
        $sanitized['effect'] = sanitize_text_field($row['idle_effect']);
    } elseif ($trigger === 'hover' && !empty($row['hover_effect'])) {
        $sanitized['effect'] = sanitize_text_field($row['hover_effect']);
    } elseif ($trigger === 'static_state') {
        $sanitized['effect'] = 'custom-transform';
    }
    $duration_key = ($trigger === 'hover') ? 'hover_duration' : 'duration';
    if (isset($row[$duration_key]) && $row[$duration_key] !== '' && $row[$duration_key] !== null) {
        $val = sanitize_text_field($row[$duration_key]);
        if (is_numeric($val)) {
            $sanitized['duration'] = $val + 0;
        }
    }
    if (isset($row['delay']) && $row['delay'] !== '' && $row['delay'] !== null) {
        $val = sanitize_text_field($row['delay']);
        if (is_numeric($val)) {
            $sanitized['delay'] = $val + 0;
        }
    }
    if (!empty($row['ease'])) {
        $sanitized['ease'] = sanitize_text_field($row['ease']);
    }
    if (isset($row['intensity']) && $row['intensity'] !== '' && $row['intensity'] !== null) {
        $val = sanitize_text_field($row['intensity']);
        if (is_numeric($val)) {
            $sanitized['intensity'] = $val + 0;
        }
    }
    if (isset($row['speed']) && $row['speed'] !== '' && $row['speed'] !== null) {
        $val = sanitize_text_field($row['speed']);
        if (is_numeric($val)) {
            $sanitized['speed'] = $val + 0;
        }
    }
    if (!empty($row['scroll_preset'])) {
        $sanitized['scrollPreset'] = sanitize_text_field($row['scroll_preset']);
    }
    if (!empty($row['scroll_trigger'])) {
        $sanitized['scroll_trigger'] = sanitize_text_field($row['scroll_trigger']);
    }
    if (!empty($row['image_direction'])) {
        $sanitized['imageDirection'] = sanitize_text_field($row['image_direction']);
    }
    if (!empty($row['container_direction'])) {
        $sanitized['containerDirection'] = sanitize_text_field($row['container_direction']);
    }
    if (!empty($row['split_mode'])) {
        $sanitized['splitMode'] = sanitize_text_field($row['split_mode']);
    }
    if (!empty($row['split_variant_char'])) {
        $sanitized['splitVariantChar'] = sanitize_text_field($row['split_variant_char']);
    }
    if (!empty($row['split_variant_word'])) {
        $sanitized['splitVariantWord'] = sanitize_text_field($row['split_variant_word']);
    }
    $is_custom = (!empty($sanitized['effect']) && $sanitized['effect'] === 'custom-transform') || (!empty($row['scroll_preset']) && $row['scroll_preset'] === 'custom');
    if ($is_custom) {
        if (isset($row['custom_x']) && $row['custom_x'] !== '' && $row['custom_x'] !== null) {
            $sanitized['x'] = floatval($row['custom_x']);
        }
        if (isset($row['custom_y']) && $row['custom_y'] !== '' && $row['custom_y'] !== null) {
            $sanitized['y'] = floatval($row['custom_y']);
        }
        if (isset($row['custom_rotate']) && $row['custom_rotate'] !== '' && $row['custom_rotate'] !== null) {
            $sanitized['rotate'] = floatval($row['custom_rotate']);
        }
        if (isset($row['custom_scale']) && $row['custom_scale'] !== '' && $row['custom_scale'] !== null) {
            $sanitized['scale'] = floatval($row['custom_scale']);
        }
        if (isset($row['custom_opacity']) && $row['custom_opacity'] !== '' && $row['custom_opacity'] !== null) {
            $sanitized['opacity'] = floatval($row['custom_opacity']);
        }
        if (isset($row['custom_blur']) && $row['custom_blur'] !== '' && $row['custom_blur'] !== null) {
            $sanitized['blur'] = floatval($row['custom_blur']);
        }
        if (isset($row['custom_start_x']) && $row['custom_start_x'] !== '' && $row['custom_start_x'] !== null) {
            $sanitized['startX'] = floatval($row['custom_start_x']);
        }
        if (isset($row['custom_start_y']) && $row['custom_start_y'] !== '' && $row['custom_start_y'] !== null) {
            $sanitized['startY'] = floatval($row['custom_start_y']);
        }
        if (isset($row['custom_start_rotate']) && $row['custom_start_rotate'] !== '' && $row['custom_start_rotate'] !== null) {
            $sanitized['startRotate'] = floatval($row['custom_start_rotate']);
        }
        if (isset($row['custom_start_scale']) && $row['custom_start_scale'] !== '' && $row['custom_start_scale'] !== null) {
            $sanitized['startScale'] = floatval($row['custom_start_scale']);
        }
        if (isset($row['custom_start_opacity']) && $row['custom_start_opacity'] !== '' && $row['custom_start_opacity'] !== null) {
            $sanitized['startOpacity'] = floatval($row['custom_start_opacity']);
        }
        if (isset($row['custom_start_blur']) && $row['custom_start_blur'] !== '' && $row['custom_start_blur'] !== null) {
            $sanitized['startBlur'] = floatval($row['custom_start_blur']);
        }
    }
    return $sanitized;
}
