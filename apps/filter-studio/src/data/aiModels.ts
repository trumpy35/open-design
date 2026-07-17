import type { AiModelDef } from '../types';

export const AI_MODELS: readonly AiModelDef[] = [
  { id: 'ddcolor', name: 'DDColor', purpose: 'Automatic photo/video colorization', installState: 'not-installed' },
  { id: 'deoldify', name: 'DeOldify', purpose: 'Legacy colorization + restoration', installState: 'not-installed' },
  { id: 'real-esrgan', name: 'Real-ESRGAN', purpose: 'AI upscaling', installState: 'not-installed' },
  { id: 'gfpgan', name: 'GFPGAN', purpose: 'Face restoration', installState: 'not-installed' },
  { id: 'codeformer', name: 'CodeFormer', purpose: 'Face restoration', installState: 'not-installed' },
  { id: 'rife', name: 'RIFE', purpose: 'Video frame interpolation', installState: 'not-installed' },
  { id: 'segment-anything', name: 'Segment Anything', purpose: 'Mask generation', installState: 'not-installed' },
];
