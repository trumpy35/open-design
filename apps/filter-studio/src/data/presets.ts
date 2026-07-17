import type { FilterPreset } from '../types';

export const FILTER_PRESETS: readonly FilterPreset[] = [
  {
    id: 'kodak-vision3',
    name: 'Kodak Vision3',
    description: 'Motion-picture negative emulation with soft highlight rolloff.',
    layerKinds: ['exposure', 'film-emulation', 'grain', 'halation', 'sharpen'],
  },
  {
    id: 'kodachrome',
    name: 'Kodachrome',
    description: 'Saturated, high-contrast slide film look.',
    layerKinds: ['exposure', 'curves', 'film-emulation', 'grain', 'sharpen'],
  },
  {
    id: 'fuji-pro-400h',
    name: 'Fuji Pro 400H',
    description: 'Cool, pastel-leaning portrait negative stock.',
    layerKinds: ['white-balance', 'skin-tone', 'film-emulation', 'grain'],
  },
  {
    id: 'portra-400',
    name: 'Portra 400',
    description: 'Warm, low-contrast portrait negative stock.',
    layerKinds: ['exposure', 'skin-tone', 'film-emulation', 'grain', 'sharpen'],
  },
  {
    id: 'cinestill-800t',
    name: 'Cinestill 800T',
    description: 'Tungsten-balanced stock with signature red halation.',
    layerKinds: ['white-balance', 'film-emulation', 'halation', 'grain'],
  },
  {
    id: 'ilford-hp5',
    name: 'Ilford HP5',
    description: 'Classic black & white push-process look.',
    layerKinds: ['exposure', 'curves', 'grain', 'sharpen'],
  },
  {
    id: 'vintage',
    name: 'Vintage',
    description: 'Faded, warm-shadowed nostalgic look.',
    layerKinds: ['exposure', 'film-fade', 'split-toning', 'grain', 'vignette'],
  },
  {
    id: 'cinematic',
    name: 'Cinematic',
    description: 'Wide dynamic range with a filmic curve and gentle bloom.',
    layerKinds: ['curves', 'split-toning', 'bloom', 'grain', 'vignette'],
  },
  {
    id: 'netflix-style',
    name: 'Netflix Style',
    description: 'Neutral, high-clarity streaming-delivery grade.',
    layerKinds: ['exposure', 'curves', 'clarity', 'sharpen'],
  },
  {
    id: 'hollywood-blockbuster',
    name: 'Hollywood Blockbuster',
    description: 'High-contrast, teal-shadow action-tentpole grade.',
    layerKinds: ['curves', 'split-toning', 'bloom', 'chromatic-aberration', 'sharpen'],
  },
  {
    id: 'orange-teal',
    name: 'Orange & Teal',
    description: 'Complementary split-tone with warm skin, cool shadows.',
    layerKinds: ['white-balance', 'skin-tone', 'split-toning', 'sharpen'],
  },
  {
    id: 'black-white-classic',
    name: 'Black & White Classic',
    description: 'Desaturated tonal grade with classic film grain.',
    layerKinds: ['exposure', 'curves', 'grain', 'vignette'],
  },
];
