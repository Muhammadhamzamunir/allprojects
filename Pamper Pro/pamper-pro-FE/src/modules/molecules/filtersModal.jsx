import React from 'react';
import { Stack, FormGroup } from '@mui/material';
import Modal from '../atoms/modal';
import Button from '../atoms/button';

const FiltersModal = ({
  open,
  onClose,
  filters = [],
  draftValues = {},
  onToggle,
  onReset,
  onApply,
}) => (
  <Modal open={open} onClose={onClose} title="Filters">
    <Stack spacing={3}>
      {filters.map(group => (
        <div key={group.id}>
          <h3 className="text-sm font-semibold text-[#0A2E2E] font-outfit mb-1">{group.label}</h3>
          <FormGroup className="flex flex-col gap-3 px-2">
            {group.options.map(option => {
              const checkboxId = `${group.id}-${option.value}`;
              const checked = Boolean(draftValues?.[group.id]?.[option.value]);
              return (
                <label
                  key={option.value}
                  htmlFor={checkboxId}
                  className="flex items-center gap-3 cursor-pointer select-none"
                >
                  <input
                    id={checkboxId}
                    type="checkbox"
                    className="sr-only"
                    checked={checked}
                    onChange={() => onToggle?.(group.id, option.value)}
                  />
                  <span
                    className={`inline-flex h-5 w-5 items-center justify-center rounded-md border ${checked ? 'border-[#0A2E2E]' : 'border-[#A3B8B8]'} bg-white`}
                  >
                    {checked && (
                      <svg
                        viewBox="0 0 12 10"
                        className="h-3 w-3 text-[#0A2E2E]"
                        fill="none"
                        aria-hidden="true"
                      >
                        <path
                          d="M1 5.2 3.667 8 11 1"
                          stroke="currentColor"
                          strokeWidth="1.5"
                          strokeLinecap="round"
                          strokeLinejoin="round"
                        />
                      </svg>
                    )}
                  </span>
                  <span className="text-sm text-[#0A2E2E]">{option.label}</span>
                </label>
              );
            })}
          </FormGroup>
        </div>
      ))}
      {!filters.length && (
        <p className="text-sm text-[#6F6F6F] font-outfit">No filters available for this view.</p>
      )}
    </Stack>
    <div className="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <Button
        variant="primary"
        size="sm"
        className="w-full sm:w-auto rounded-[12px]!"
        style={{
          backgroundColor: 'transparent',
          color: '#0A2E2E',
          border: '1px solid #0A2E2E',
        }}
        onClick={onReset}
      >
        Reset
      </Button>
      <Button
        variant="secondary"
        size="sm"
        className="w-full sm:w-auto rounded-[12px]!"
        onClick={onApply}
      >
        Apply Filters
      </Button>
    </div>
  </Modal>
);

export default FiltersModal;
