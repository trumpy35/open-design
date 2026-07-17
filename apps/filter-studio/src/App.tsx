import { useState } from 'react';

import { AiColorizer } from './sections/AiColorizer';
import { AiFilters } from './sections/AiFilters';
import { AiRestoration } from './sections/AiRestoration';
import { BatchProcessing } from './sections/BatchProcessing';
import { Dashboard } from './sections/Dashboard';
import { ExportCenter } from './sections/ExportCenter';
import { LutCreator } from './sections/LutCreator';
import { Photos } from './sections/Photos';
import { Settings } from './sections/Settings';
import { Videos } from './sections/Videos';

type SectionId =
  | 'dashboard'
  | 'photos'
  | 'videos'
  | 'ai-filters'
  | 'lut-creator'
  | 'ai-colorizer'
  | 'ai-restoration'
  | 'batch-processing'
  | 'export-center'
  | 'settings';

const SECTIONS: ReadonlyArray<{ id: SectionId; label: string }> = [
  { id: 'dashboard', label: 'Dashboard' },
  { id: 'photos', label: 'Photos' },
  { id: 'videos', label: 'Videos' },
  { id: 'ai-filters', label: 'AI Filters' },
  { id: 'lut-creator', label: 'LUT Creator' },
  { id: 'ai-colorizer', label: 'AI Colorizer' },
  { id: 'ai-restoration', label: 'AI Restoration' },
  { id: 'batch-processing', label: 'Batch Processing' },
  { id: 'export-center', label: 'Export Center' },
  { id: 'settings', label: 'Settings' },
];

function renderSection(section: SectionId): JSX.Element {
  switch (section) {
    case 'dashboard':
      return <Dashboard />;
    case 'photos':
      return <Photos />;
    case 'videos':
      return <Videos />;
    case 'ai-filters':
      return <AiFilters />;
    case 'lut-creator':
      return <LutCreator />;
    case 'ai-colorizer':
      return <AiColorizer />;
    case 'ai-restoration':
      return <AiRestoration />;
    case 'batch-processing':
      return <BatchProcessing />;
    case 'export-center':
      return <ExportCenter />;
    case 'settings':
      return <Settings />;
  }
}

export function App(): JSX.Element {
  const [activeSection, setActiveSection] = useState<SectionId>('ai-filters');

  return (
    <div className="fs-shell">
      <aside className="fs-sidebar">
        <div className="fs-brand">AI Filter Studio</div>
        <nav className="fs-nav">
          {SECTIONS.map((section) => (
            <button
              key={section.id}
              type="button"
              className={section.id === activeSection ? 'fs-nav-item fs-nav-item-active' : 'fs-nav-item'}
              aria-current={section.id === activeSection ? 'page' : undefined}
              onClick={() => setActiveSection(section.id)}
            >
              {section.label}
            </button>
          ))}
        </nav>
      </aside>
      <main className="fs-main">{renderSection(activeSection)}</main>
    </div>
  );
}
