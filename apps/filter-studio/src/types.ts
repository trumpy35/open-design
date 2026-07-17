export type BlendMode =
  | 'normal'
  | 'multiply'
  | 'screen'
  | 'overlay'
  | 'soft-light'
  | 'hard-light'
  | 'color-dodge'
  | 'color-burn'
  | 'darken'
  | 'lighten'
  | 'difference'
  | 'luminosity';

export const BLEND_MODES: readonly BlendMode[] = [
  'normal',
  'multiply',
  'screen',
  'overlay',
  'soft-light',
  'hard-light',
  'color-dodge',
  'color-burn',
  'darken',
  'lighten',
  'difference',
  'luminosity',
];

export type FilterOperationKind =
  | 'exposure'
  | 'curves'
  | 'hsl'
  | 'white-balance'
  | 'skin-tone'
  | 'film-emulation'
  | 'ai-face-enhance'
  | 'ai-upscale'
  | 'noise-reduction'
  | 'clarity'
  | 'sharpen'
  | 'glow'
  | 'bloom'
  | 'halation'
  | 'chromatic-aberration'
  | 'grain'
  | 'film-dust'
  | 'film-fade'
  | 'split-toning'
  | 'vignette'
  | 'lens-blur'
  | 'mask'
  | 'lut';

export interface FilterOperationDef {
  kind: FilterOperationKind;
  label: string;
  /** True for operations that call out to an AI model rather than a deterministic pixel op. */
  isAiOperation: boolean;
}

export interface FilterLayer {
  id: string;
  kind: FilterOperationKind;
  label: string;
  enabled: boolean;
  /** 0-100 */
  opacity: number;
  blendMode: BlendMode;
}

export interface FilterStack {
  id: string;
  name: string;
  layers: FilterLayer[];
}

export interface FilterPreset {
  id: string;
  name: string;
  description: string;
  layerKinds: FilterOperationKind[];
}

export type AiModelInstallState = 'not-installed' | 'installing' | 'installed';

export interface AiModelDef {
  id: string;
  name: string;
  purpose: string;
  installState: AiModelInstallState;
}
