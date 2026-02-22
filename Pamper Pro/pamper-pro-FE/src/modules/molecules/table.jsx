import { useEffect, useMemo, useState } from 'react';
import { useDispatch, useSelector } from 'react-redux';
import debounce from 'lodash/debounce';
import { Menu, MenuItem } from '@mui/material';
import Filter from '../../components/svgIcons/Filter';
import ChevronLeft from '../../components/svgIcons/chevronLeft';
import ChevronRight from '../../components/svgIcons/chevronRight';
import SearchIcon from '../../components/svgIcons/search';
import FiltersModal from './filtersModal';
import {
  selectTableQuery,
  setPage,
  setSearch,
  setSort,
  setFilters,
  clearFilters,
  removeFilter,
} from '../../store/slices/tableSlice';
import ChevronDown from '../../components/svgIcons/chevronDown';
import SwapVertIcon from '@mui/icons-material/SwapVert';
const defaultPagination = {
  page: 1,
  totalPages: 1,
  limit: 10,
  total: 0,
  hasNext: false,
  hasPrev: false,
};
const DEFAULT_SORTS = [
  { value: 'asc', label: 'Oldest First' },
  { value: 'desc', label: 'Latest Last' },
];

// Generate equal-width columns template based on number of columns
const generateEqualColumnsTemplate = columnCount => {
  if (columnCount === 0) return '1fr';
  return Array(columnCount).fill('1fr').join(' ');
};
const getValueByPath = (obj, path) => {
  if (!path) return undefined;
  return path.split('.').reduce((acc, key) => (acc ? acc[key] : undefined), obj);
};

export const extractActiveValues = values =>
  Array.isArray(values)
    ? values.filter(Boolean)
    : Object.keys(values || {}).filter(option => values?.[option]);

export const sanitizeFilterMap = filters =>
  Object.entries(filters || {}).reduce((acc, [groupId, values]) => {
    const activeValues = extractActiveValues(values);
    if (activeValues.length) {
      acc[groupId] = activeValues.reduce((map, value) => ({ ...map, [value]: true }), {});
    }
    return acc;
  }, {});

export const buildFilterChipsFromConfig = (filters = {}, definitions = []) => {
  const chips = [];
  Object.entries(filters || {}).forEach(([groupId, values]) => {
    const activeValues = extractActiveValues(values);
    if (!activeValues.length) return;
    const definition = definitions.find(def => def.id === groupId);
    activeValues.forEach(value => {
      const label = definition?.options?.find(option => option.value === value)?.label || value;
      chips.push({
        id: `${groupId}-${value}`,
        label,
        value,
        groupId,
        removable: true,
      });
    });
  });
  return chips;
};

export const buildFiltersPayload = (filtersMap = {}, definitions = []) =>
  definitions.map(group => ({
    ...group,
    options: group.options.map(option => ({
      ...option,
      checked: Boolean(filtersMap?.[group.id]?.[option.value]),
    })),
  }));

// Auto-detect rowKey from data
const detectRowKey = data => {
  if (!Array.isArray(data) || data.length === 0) return '_id';
  const firstRow = data[0];
  if (firstRow?._id !== undefined) return '_id';
  if (firstRow?.id !== undefined) return 'id';
  if (firstRow?.uid !== undefined) return 'uid';
  if (firstRow?.name !== undefined) return 'name';
  if (firstRow?.email !== undefined) return 'email';
  return '_id'; // default fallback
};

const Table = ({
  title,
  headerClassName = '',
  columns = [],
  data = [],
  rowKey, // Optional - will auto-detect if not provided
  columnTemplate, // Optional - will auto-generate equal columns if not provided
  filtersConfig = [],
  searchPlaceholder = 'Search',
  sortOptions = DEFAULT_SORTS,
  pagination,
  isLoading = false,
  onRowClick,
  renderExpandedRow,
  expandedRowId,
  rowClassName = '',
  contentParentClassName = '',
  // Legacy props for backward compatibility (optional)
  filterChips,
  activeFilters: externalActiveFilters,
  onFilterApply: externalOnFilterApply,
  onChipRemove: externalOnChipRemove,
  onClearFilters: externalOnClearFilters,
  searchValue: externalSearchValue,
  onSearchChange: externalOnSearchChange,
  sortValue: externalSortValue,
  onSortChange: externalOnSortChange,
  onPageChange: externalOnPageChange,
}) => {
  const dispatch = useDispatch();
  const query = useSelector(selectTableQuery);

  // Use Redux state by default, fallback to external props for backward compatibility
  const activeFilters = externalActiveFilters ?? query.filters;
  const searchValue = externalSearchValue ?? query.search;
  const sortValue = externalSortValue ?? query.sort;

  // Auto-detect rowKey if not provided
  const detectedRowKey = useMemo(() => rowKey || detectRowKey(data), [rowKey, data]);

  const [searchInput, setSearchInput] = useState(searchValue);
  const [isFilterModalOpen, setFilterModalOpen] = useState(false);
  const [draftFilters, setDraftFilters] = useState(activeFilters || {});
  const [sortAnchor, setSortAnchor] = useState(null);

  useEffect(() => {
    setSearchInput(searchValue ?? '');
  }, [searchValue]);

  useEffect(() => {
    if (!isFilterModalOpen) {
      setDraftFilters(activeFilters || {});
    }
  }, [activeFilters, isFilterModalOpen]);

  const visibleColumns = useMemo(
    () => columns.filter(column => !!column && column.visible !== false),
    [columns]
  );
  useEffect(() => {
    return () => {
      dispatch(clearFilters());
    };
  }, []);

  // Auto-generate column template if not provided
  const resolvedColumnTemplate = useMemo(() => {
    if (columnTemplate) return columnTemplate;
    return generateEqualColumnsTemplate(visibleColumns.length);
  }, [columnTemplate, visibleColumns.length]);

  const rows = Array.isArray(data) ? data : [];
  const derivedFilterChips = useMemo(
    () =>
      filterChips && filterChips.length
        ? filterChips
        : buildFilterChipsFromConfig(activeFilters, filtersConfig),
    [filterChips, activeFilters, filtersConfig]
  );
  const resolvedPage = pagination?.page ?? defaultPagination.page;
  const resolvedTotalPages =
    pagination?.totalPages ??
    Math.max(
      1,
      Math.ceil((pagination?.total ?? 0) / (pagination?.limit ?? defaultPagination.limit))
    );
  const paginationState = {
    page: resolvedPage,
    totalPages: resolvedTotalPages,
    hasNext:
      typeof pagination?.hasNext === 'boolean'
        ? pagination.hasNext
        : resolvedPage < resolvedTotalPages,
    hasPrev: typeof pagination?.hasPrev === 'boolean' ? pagination.hasPrev : resolvedPage > 1,
  };

  const debouncedSearch = useMemo(
    () =>
      debounce(value => {
        if (externalOnSearchChange) {
          externalOnSearchChange(value);
        } else {
          dispatch(setSearch(value));
        }
      }, 300),
    [externalOnSearchChange, dispatch]
  );

  useEffect(
    () => () => {
      debouncedSearch.cancel();
    },
    [debouncedSearch]
  );

  const handleSearchInput = event => {
    const value = event.target.value;
    setSearchInput(value);
    debouncedSearch(value);
  };

  const handleSortMenuOpen = event => {
    setSortAnchor(event.currentTarget);
  };

  const handleSortMenuClose = () => {
    setSortAnchor(null);
  };

  const handleSortSelection = value => {
    if (externalOnSortChange) {
      externalOnSortChange(value);
    } else {
      dispatch(setSort(value));
    }
    setSortAnchor(null);
  };

  const handleFilterToggle = (groupId, optionValue) => {
    setDraftFilters(prev => {
      const currentGroup = prev[groupId] || {};
      const nextGroup = { ...currentGroup, [optionValue]: !currentGroup[optionValue] };
      if (!nextGroup[optionValue]) {
        delete nextGroup[optionValue];
      }
      const next = { ...prev };
      if (Object.keys(nextGroup).length) {
        next[groupId] = nextGroup;
      } else {
        delete next[groupId];
      }
      return next;
    });
  };

  const handleResetFilters = () => {
    setDraftFilters({});
    if (externalOnFilterApply) {
      externalOnFilterApply({});
    } else {
      dispatch(setFilters({}));
    }
  };

  const handleClearAllFilters = () => {
    setDraftFilters({});
    if (externalOnFilterApply) {
      const afterApply = () => {
        if (externalOnClearFilters) {
          externalOnClearFilters();
        } else {
          dispatch(clearFilters());
        }
      };
      const result = externalOnFilterApply({});
      if (result?.then) {
        result.finally(afterApply);
      } else {
        afterApply();
      }
    } else {
      dispatch(clearFilters());
    }
  };

  const handleApplyFilters = () => {
    const sanitized = sanitizeFilterMap(draftFilters);
    if (externalOnFilterApply) {
      externalOnFilterApply(sanitized);
    } else {
      dispatch(setFilters(sanitized));
    }
    setFilterModalOpen(false);
  };

  const handlePageChange = nextPage => {
    if (!nextPage || nextPage === paginationState.page) return;
    if (externalOnPageChange) {
      externalOnPageChange(nextPage);
    } else {
      dispatch(setPage(nextPage));
    }
  };

  const handlePrev = () => {
    if (paginationState.hasPrev) {
      handlePageChange(paginationState.page - 1);
    }
  };

  const handleNext = () => {
    if (paginationState.hasNext) {
      handlePageChange(paginationState.page + 1);
    }
  };

  const renderCell = (row, column) => {
    if (typeof column.render === 'function') {
      return column.render(row);
    }
    const value = getValueByPath(row, column.value || column.key);
    return value ?? '-';
  };

  const hasFilters = filtersConfig.length > 0;
  const hasSortOptions = sortOptions.length > 0;
  const currentSortLabel =
    sortValue === 'default'
      ? 'default'
      : sortOptions.find(option => option.value === sortValue)?.label || sortValue;

  const loader = (
    <div className="flex flex-col items-center justify-center rounded-[20px] bg-white py-16 text-center">
      <span className="mb-3 h-8 w-8 animate-spin rounded-full border-4 border-[#0A2E2E] border-t-transparent" />
      <p className="text-sm font-medium text-[#0A2E2E]">Loading data…</p>
    </div>
  );

  const content = isLoading ? (
    loader
  ) : rows.length > 0 ? (
    <div className="overflow-x-auto">
      <div
        className={`${contentParentClassName || 'space-y-3'}`}
        style={{ minWidth: 'max-content' }}
      >
        <div
          className={`grid-cols-1 items-center rounded-full bg-[#004D4D] px-7 py-4  text-xs font-semibold uppercase tracking-[0.12em] text-white grid ${headerClassName}`}
          style={{ gridTemplateColumns: resolvedColumnTemplate, minWidth: 'max-content' }}
        >
          {visibleColumns.map((column, index) => (
            <p key={index || column.id || column.key} className="text-sm font-medium uppercase">
              {column.headerRender ? column.headerRender() : column.label}
            </p>
          ))}
        </div>

        {rows.map((row, index) => {
          const isExpanded = expandedRowId === row[detectedRowKey];
          return (
            <div
              key={index ?? row[detectedRowKey] ?? JSON.stringify(row)}
              data-table-row="true"
              className={`grid gap-4 rounded-[18px] border border-transparent bg-white px-5 py-4  transition hover:border-[#C1D7D7] ${rowClassName || ''} ${
                isExpanded ? 'pb-0' : ''
              }`}
              style={{ minWidth: 'max-content' }}
            >
              <div
                className={`grid gap-4 ${onRowClick ? 'cursor-pointer' : ''}`}
                style={{ gridTemplateColumns: resolvedColumnTemplate, minWidth: 'max-content' }}
                onClick={e => {
                  const target = e.target;
                  
                  // Check if click is on interactive elements (buttons, links, etc.)
                  const isInteractiveElement =
                    target.tagName === 'BUTTON' ||
                    target.tagName === 'A' ||
                    target.closest('button') !== null ||
                    target.closest('a') !== null ||
                    target.closest('[role="button"]') !== null ||
                    target.closest('[role="menuitem"]') !== null;
                  
                  // Check if click is on Material-UI Menu components (menu content)
                  const isMenuElement =
                    target.closest('.MuiMenu-root') !== null ||
                    target.closest('.MuiPaper-root') !== null ||
                    target.closest('[role="menu"]') !== null;
                  
                  // Check if click is on backdrop (clicking outside menu to close it)
                  const isBackdrop = target.classList?.contains('MuiBackdrop-root');
                  
                  // Check if click is outside the row element
                  const rowElement = e.currentTarget.closest('[data-table-row]');
                  const clickedElement = target.closest('[data-table-row]');
                  const isClickOutsideRow = rowElement && clickedElement !== rowElement;
                  
                  // Don't trigger row click if:
                  // 1. Click is on interactive element (button, link, menu item)
                  // 2. Click is on menu element (menu content itself)
                  // 3. Click is on backdrop (outside menu - let menu close, but don't trigger row click)
                  // 4. Click is outside the row entirely
                  if (!isInteractiveElement && !isMenuElement && !isBackdrop && !isClickOutsideRow) {
                    onRowClick?.(row);
                  }
                }}
              >
                {visibleColumns.map(column => (
                  <div
                    key={column.id || column.key}
                    className={`flex items-center text-sm text-[#1C1C1C] ${column.className || ''}`}
                  >
                    {renderCell(row, column)}
                  </div>
                ))}
              </div>
              {isExpanded && renderExpandedRow && (
                <div className="col-span-full border-t border-[#E5E5E5] pt-4 pb-4">
                  {renderExpandedRow(row)}
                </div>
              )}
            </div>
          );
        })}
      </div>
    </div>
  ) : (
    <div className="flex flex-col items-center justify-center rounded-[20px] bg-white py-12 text-center text-sm text-[#6B6B6B]">
      <p className="mt-4 font-semibold text-[#0A2E2E]">{'No data available'}</p>
    </div>
  );

  return (
    <section className="rounded-[32px] bg-[#E6EDED] md:p-6 p-4 w-full max-w-full overflow-x-hidden">
      <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
          {title && (
            <h2 className="font-outfit text-[28px] font-medium leading-tight text-black">
              {title}
            </h2>
          )}
        </div>
        <div className="flex gap-3 sm:flex-row sm:items-center">
          <label className="flex flex-1 items-center gap-2 rounded-[10.7px] bg-white px-4 py-2.5 text-sm text-[#5A5A5A] focus-within:ring-[#0A2E2E]">
            <SearchIcon />
            <input
              type="search"
              value={searchInput}
              onChange={handleSearchInput}
              placeholder={searchPlaceholder}
              className="w-full bg-transparent text-sm font-normal text-[#1C1C1C] placeholder:text-[#A4A4A4] focus:outline-none"
            />
          </label>
          {hasSortOptions && (
            <>
              <button
                onClick={handleSortMenuOpen}
                type="button"
                className="rounded-[10.7px] bg-white px-4 cursor-pointer py-2.5 text-sm font-medium text-[#4A4A4A] "
              >
                <span className="hidden md:block">
                  {' '}
                  Sort: <span className="text-[#868686] font-normal ml-1">{currentSortLabel}</span>
                </span>
                <span className="block md:hidden">
                  <SwapVertIcon className="w-5 h-5" />
                </span>
              </button>

              <Menu
                anchorEl={sortAnchor}
                open={Boolean(sortAnchor)}
                onClose={handleSortMenuClose}
                anchorOrigin={{ vertical: 'bottom', horizontal: 'right' }}
                transformOrigin={{ vertical: 'top', horizontal: 'right' }}
                PaperProps={{ sx: { borderRadius: '16px', py: 1, marginTop: '10px' } }}
              >
                <MenuItem
                  selected={sortValue === 'default'}
                  onClick={() => handleSortSelection('default')}
                >
                  Default
                </MenuItem>
                {sortOptions.map(option => (
                  <MenuItem
                    key={option.value}
                    selected={sortValue === option.value}
                    onClick={() => handleSortSelection(option.value)}
                  >
                    {option.label}
                  </MenuItem>
                ))}
              </Menu>
            </>
          )}
        </div>
      </div>

      <div className="mt-5 flex  gap-4 md:flex-row items-start lg:items-center justify-between">
        <div className="flex flex-wrap items-center gap-3">
          {hasFilters && (
            <button
              type="button"
              onClick={() => setFilterModalOpen(true)}
              className="inline-flex h-10 w-10 items-center justify-center rounded-[10.7px] bg-white cursor-pointer"
            >
              <Filter />
            </button>
          )}
          <div
            className="hidden md:flex flex-wrap items-center gap-2"
            key={filterChips?.length + data?.length + title}
          >
            {derivedFilterChips.map(chip => (
              <span
                key={chip.id || chip.label}
                className="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-medium text-[#4A4A4A]"
              >
                {chip.label}
                {chip.removable && (
                  <button
                    type="button"
                    onClick={() => {
                      if (externalOnChipRemove) {
                        externalOnChipRemove(chip);
                      } else {
                        dispatch(removeFilter({ groupId: chip.groupId, value: chip.value }));
                      }
                    }}
                    className="flex h-4 w-4 items-center justify-center rounded-full bg-[#F2F2F2] text-xs font-bold text-[#555555]"
                    aria-label={`Remove ${chip.label}`}
                  >
                    ✕
                  </button>
                )}
              </span>
            ))}
            {derivedFilterChips.length > 0 && (
              <button
                type="button"
                onClick={handleClearAllFilters}
                className="text-sm font-medium text-[#7C7C7C] cursor-pointer underline-offset-4 hover:underline"
              >
                {`Clear all (${derivedFilterChips.length})`}
              </button>
            )}
          </div>
        </div>
        {(pagination || externalOnPageChange) && (
          <div className="flex whitespace-nowrap items-center gap-4 text-sm font-medium text-[#505050]">
            <span>
              {paginationState.page}{' '}
              <span className="text-[#ACACAC]">of {paginationState.totalPages}</span>
            </span>
            <div className="inline-flex items-center gap-2 px-2 py-1">
              <button
                type="button"
                onClick={handlePrev}
                className={`inline-flex h-8 w-8 items-center justify-center rounded-[10.7px] bg-white ${
                  paginationState.hasPrev
                    ? 'text-[#0A2E2E] cursor-pointer'
                    : 'cursor-not-allowed text-[#C8C8C8]'
                }`}
                disabled={!paginationState.hasPrev}
              >
                <ChevronLeft />
              </button>
              <button
                type="button"
                onClick={handleNext}
                className={`inline-flex h-8 w-8 items-center justify-center rounded-[10.7px] bg-white ${
                  paginationState.hasNext
                    ? 'text-[#0A2E2E] cursor-pointer'
                    : 'cursor-not-allowed text-[#C8C8C8]'
                }`}
                disabled={!paginationState.hasNext}
              >
                <ChevronRight />
              </button>
            </div>
          </div>
        )}
      </div>
      <div
        className="flex flex-wrap items-center gap-2 mt-4 md:hidden"
        key={filterChips?.length + data?.length + title}
      >
        {derivedFilterChips.map(chip => (
          <span
            key={chip.id || chip.label}
            className="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-medium text-[#4A4A4A]"
          >
            {chip.label}
            {chip.removable && (
              <button
                type="button"
                onClick={() => {
                  if (externalOnChipRemove) {
                    externalOnChipRemove(chip);
                  } else {
                    dispatch(removeFilter({ groupId: chip.groupId, value: chip.value }));
                  }
                }}
                className="flex h-4 w-4 items-center justify-center rounded-full bg-[#F2F2F2] text-xs font-bold text-[#555555]"
                aria-label={`Remove ${chip.label}`}
              >
                ✕
              </button>
            )}
          </span>
        ))}
        {derivedFilterChips.length > 0 && (
          <button
            type="button"
            onClick={handleClearAllFilters}
            className="text-sm font-medium text-[#7C7C7C] cursor-pointer underline-offset-4 hover:underline"
          >
            {`Clear all (${derivedFilterChips.length})`}
          </button>
        )}
      </div>

      <div className="mt-6">{content}</div>

      {hasFilters && (
        <FiltersModal
          open={isFilterModalOpen}
          onClose={() => setFilterModalOpen(false)}
          filters={filtersConfig}
          draftValues={draftFilters}
          onToggle={handleFilterToggle}
          onReset={handleResetFilters}
          onApply={handleApplyFilters}
        />
      )}
    </section>
  );
};

export default Table;

// Hook to get filters payload for API calls
export const useTableFiltersPayload = (filtersConfig = []) => {
  const query = useSelector(selectTableQuery);
  return useMemo(
    () => buildFiltersPayload(query.filters, filtersConfig),
    [query.filters, filtersConfig]
  );
};

// Hook to get the full query with filters payload
export const useTableQuery = (options = {}) => {
  const { filtersConfig = [], ...restOptions } = options;
  const query = useSelector(selectTableQuery);
  const filtersPayload = useMemo(
    () => buildFiltersPayload(query.filters, filtersConfig),
    [query.filters, filtersConfig]
  );
  return useMemo(
    () => ({
      ...query,
      ...(restOptions || {}),
      filters: filtersPayload,
    }),
    [query, filtersPayload, restOptions]
  );
};
