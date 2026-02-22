import React, { useEffect, useCallback, useMemo, useReducer, useRef, useState } from 'react';
import { useNavigate, useSearchParams } from 'react-router-dom';
import { useSelector } from 'react-redux';
import debounce from 'lodash/debounce';
import FiltersSidebar from '../../components/client/dashboard/filtersSidebar';
import ServiceCategories from '../../components/client/dashboard/serviceCategories';
import { useFilterQuery } from '../../store/api/client/searchApi';
import { selectCurrentLocation } from '../../store/slices/locationSlice';
import Loader from '../../modules/atoms/loader';
import SearchIcon from '@mui/icons-material/Search';
import ClearIcon from '@mui/icons-material/Clear';
import { Calender as CalendarIcon } from '../../components/svgIcons/calender';
import TimerClock from '../../components/svgIcons/timerClock';
import Arrow3 from '../../components/svgIcons/arrow3';
import DashboardProfessionalCard from '../../modules/molecules/dashboardProfessionalCard';
import { DatePicker } from '@mui/x-date-pickers/DatePicker';
import { Popover, Pagination, Stack, Drawer, IconButton } from '@mui/material';
import { LocalizationProvider } from '@mui/x-date-pickers/LocalizationProvider';
import { AdapterDayjs } from '@mui/x-date-pickers/AdapterDayjs';
import dayjs from 'dayjs';
import Filter from '../../components/svgIcons/Filter';

const initialState = {
  searchQuery: '',
  sortBy: null,
  quickFilters: { topRated: false, nearestToMe: false, availableToday: false },
  selectedRating: null,
  mainServiceId: null,
  category: null,
  date: null,
  page: 1,
};

const reducer = (state, action) => {
  switch (action.type) {
    case 'SET_SEARCH':
      return { ...state, searchQuery: action.payload };
    case 'SET_SORT_BY':
      return { ...state, sortBy: action.payload };
    case 'SET_QUICK_FILTERS':
      return { ...state, quickFilters: action.payload };
    case 'SET_RATING':
      return { ...state, selectedRating: action.payload };
    case 'SET_MAIN_SERVICE':
      return { ...state, mainServiceId: action.payload };
    case 'SET_DATE':
      return { ...state, date: action.payload };
    case 'SET_PAGE':
      return { ...state, page: action.payload };
    case 'INIT_FROM_URL':
      return { ...state, ...action.payload };
    default:
      return state;
  }
};

const sortProfessionals = (professionals, sortBy) => {
  if (!sortBy || professionals.length === 0) return professionals;

  const sorted = [...professionals];
  const getName = p => (p.name || p.businessName || '').toLowerCase();
  const getRating = p => p.rating || p.averageRating || 0;

  switch (sortBy) {
    case 'nameAscending':
      return sorted.sort((a, b) => getName(a).localeCompare(getName(b)));
    case 'nameDescending':
      return sorted.sort((a, b) => getName(b).localeCompare(getName(a)));
    case 'ratingAscending':
      return sorted.sort((a, b) => getRating(a) - getRating(b));
    case 'ratingDescending':
      return sorted.sort((a, b) => getRating(b) - getRating(a));
    default:
      return sorted;
  }
};

export default function ClientSearch() {
  const navigate = useNavigate();
  const [searchParams, setSearchParams] = useSearchParams();
  const currentLocation = useSelector(selectCurrentLocation);
  const [state, dispatch] = useReducer(reducer, initialState);
  const isInitialMount = useRef(true);
  const prevSearchQueryRef = useRef(state.searchQuery);
  const stateRef = useRef(state);
  const currentLocationRef = useRef(currentLocation);
  const [datePickerOpen, setDatePickerOpen] = useState(false);
  const [debouncedSearchQuery, setDebouncedSearchQuery] = useState(state.searchQuery);
  const [filterDrawerOpen, setFilterDrawerOpen] = useState(false);
  // Keep refs updated
  useEffect(() => {
    stateRef.current = state;
  }, [state]);

  useEffect(() => {
    currentLocationRef.current = currentLocation;
  }, [currentLocation]);

  

  // Debounce search query
  useEffect(() => {
    const timer = setTimeout(() => {
      setDebouncedSearchQuery(state.searchQuery);
    }, 500);

    return () => clearTimeout(timer);
  }, [state.searchQuery]);

  // Build API params
  const apiParams = useMemo(() => {
    const params = {};

    if (debouncedSearchQuery.trim()) params.name = debouncedSearchQuery.trim();
    if (state.mainServiceId) params.mainServiceId = state.mainServiceId;
    if (state.quickFilters.topRated) params.topRated = true;
    if (state.quickFilters.availableToday) params.availableToday = true;
    if (state.quickFilters.favorite) params.favorite = true;
    if (state.quickFilters.nearestToMe) {
      params.nearestToMe = true;
      if (currentLocation?.coordinates?.length === 2) {
        const [lat, lng] = currentLocation.coordinates;
        params.location = `${lng},${lat}`;
      }
    }
    if (state.date) params.date = state.date;
    if (state.selectedRating) params.rating = parseFloat(state.selectedRating);
    params.page = state.page || 1;
    params.limit = 12;

    return params;
  }, [debouncedSearchQuery, state.mainServiceId, state.quickFilters, state.date, state.selectedRating, state.page, currentLocation]);

  // Update URL
  const updateURL = useCallback(() => {
    const params = new URLSearchParams();
    if (state.searchQuery.trim()) params.set('search', state.searchQuery.trim());
    if (state.sortBy) params.set('sortBy', state.sortBy);
    if (state.category) params.set('category', state.category);
    if (state.selectedRating) params.set('rating', state.selectedRating);
    if (state.date) params.set('date', state.date);
    if (state.mainServiceId) params.set('category', state.mainServiceId);
    if (state.page > 1) params.set('page', state.page.toString());
    Object.entries(state.quickFilters).forEach(([key, value]) => {
      if (value) params.set(key, 'true');
    });

    setSearchParams(params, { replace: true });
  }, [setSearchParams, state]);

  // Use normal query
  const { data: filterData, isLoading, isFetching } = useFilterQuery(apiParams);

  // Update URL when state changes
  useEffect(() => {
    if (isInitialMount.current) return;
    updateURL();
  }, [state.searchQuery, state.sortBy, state.category, state.selectedRating, state.date, state.mainServiceId, state.quickFilters, state.page, updateURL]);

  // Initialize from URL params
  useEffect(() => {
    const urlSearch = searchParams.get('search') || '';
    const urlCategory = searchParams.get('category') || '';
    const urlSortBy = searchParams.get('sortBy') || '';
    const urlDate = searchParams.get('date') || '';
    const urlRating = searchParams.get('rating');
    const urlPage = searchParams.get('page');
    const quickFilters = {};

    searchParams.forEach((value, key) => {
      if (value === 'true' && ['topRated', 'nearestToMe', 'availableToday', 'favorite'].includes(key)) {
        quickFilters[key] = true;
      }
    });

    const hasUrlParams = urlSearch || urlCategory || urlSortBy || Object.keys(quickFilters).length > 0 || urlRating || urlDate || urlPage;

    if (hasUrlParams) {
      dispatch({
        type: 'INIT_FROM_URL',
        payload: {
          searchQuery: urlSearch,
          date: urlDate || null,
          sortBy: urlSortBy || null,
          quickFilters: Object.keys(quickFilters).length > 0 ? quickFilters : initialState.quickFilters,
          selectedRating: urlRating || null,
          mainServiceId: urlCategory,
          page: urlPage ? parseInt(urlPage, 10) : 1,
        },
      });
      // Set debounced search query immediately on init
      setDebouncedSearchQuery(urlSearch);
    }
    isInitialMount.current = false;
  }, []);



  const professionals = useMemo(
    () => sortProfessionals(filterData?.data || [], state.sortBy),
    [filterData?.data, state.sortBy]
  );


  const handleFilterChange = newFilters => {
    // Merge new filters with existing state
    if (newFilters.sortBy !== undefined) {
      dispatch({ type: 'SET_SORT_BY', payload: newFilters.sortBy });
    }
    if (newFilters.quickFilters) {
      dispatch({ type: 'SET_QUICK_FILTERS', payload: newFilters.quickFilters });
    }
    if (newFilters.selectedRating !== undefined) {
      dispatch({ type: 'SET_RATING', payload: newFilters.selectedRating });
    }
    if (newFilters.mainServiceId !== undefined) {
      dispatch({ type: 'SET_MAIN_SERVICE', payload: newFilters.mainServiceId });
    }
  };

  const handleServiceClick = serviceId => {
    dispatch({ type: 'SET_MAIN_SERVICE', payload: serviceId });
    dispatch({ type: 'SET_PAGE', payload: 1 });
  };

  const handlePageChange = (event, value) => {
    dispatch({ type: 'SET_PAGE', payload: value });
  };

  const handleDateChange = date => {
    const dateString = date ? dayjs(date).format('YYYY-MM-DD') : null;
    dispatch({ type: 'SET_DATE', payload: dateString });
    setDatePickerOpen(false);
  };

  const formatDisplayDate = dateString => {
    if (!dateString) return 'Any Date';
    return dayjs(dateString).format('MMM DD, YYYY');
  };

  return (
    <div className="bg-[#FFFFFF] min-h-screen w-full">
      <div className="flex flex-col lg:flex-row gap-8">
        <div className="lg:w-[269px] lg:shrink-0 hidden lg:block">
          <FiltersSidebar
            filters={{
              sortBy: state.sortBy,
              quickFilters: state.quickFilters,
              selectedRating: state.selectedRating,
            }}
            onFilterChange={handleFilterChange}
          />
        </div>

        <div className="flex-1 min-w-0 lg:ml-0">
          <div className="mb-6 flex w-full flex-1 flex-col lg:flex-row items-start lg:items-center justify-between gap-4 lg:gap-0">
            <div className="flex-1 w-full lg:w-auto">
              <h2 className="text-[#2E2E2E] font-bold text-[20px] sm:text-[22px] lg:text-[24px] font-outfit mb-4 lg:mb-[22px]">Services for You</h2>
            </div>
            <div className="bg-[#1C1C1C]/17 backdrop-blur-[31.2px] w-full lg:w-auto lg:rounded-[100px] rounded-2xl p-[8px] sm:p-[10px] flex flex-col sm:flex-row gap-2 sm:gap-[6px] items-stretch">
              <div className="flex-1 w-full sm:w-auto">
                <div className="bg-white rounded-[45px] h-[41px] flex items-center gap-[10px] pl-[14px] pr-[4px] py-[10px]">
                  <SearchIcon className="text-[#A4A4A4] w-5 h-5 sm:w-6 sm:h-6 shrink-0" />
                  <input
                    type="text"
                    placeholder="Search by professional, Service"
                    value={state.searchQuery}
                    onChange={e => dispatch({ type: 'SET_SEARCH', payload: e.target.value })}
                    className="flex-1 outline-none text-[14px] sm:text-[15px] font-outfit font-normal text-[#A4A4A4] bg-transparent min-w-0"
                  />
                </div>
              </div>
             <div className='flex items-center gap-2 w-full sm:w-auto'>
             <LocalizationProvider dateAdapter={AdapterDayjs}>
                <DatePicker
                  value={state.date && dayjs(state.date).isValid() ? dayjs(state.date) : null}
                  onChange={handleDateChange}
                  open={datePickerOpen}
                  onOpen={() => setDatePickerOpen(true)}
                  onClose={() => setDatePickerOpen(false)}
                  format={state.date ? 'MM/DD/YYYY' : 'Any Date'}
                  slotProps={{
                    textField: {
                      inputProps: {
                        placeholder: 'Any Date',
                      },
                      onClick: () => setDatePickerOpen(true),
                      sx: {
                        width: '100%',
                        flex: '1 1 0%',
                        '@media (min-width: 640px)': {
                          width: 'auto',
                          flex: 'none',
                        },
                        '& .MuiPickersOutlinedInput-root': {
                          borderRadius: '45px',
                          height: '41px',
                          backgroundColor: 'white',
                          width: '100%',
                          '@media (min-width: 640px)': {
                            width: 'auto',
                            maxWidth: '160px',
                          },
                          paddingLeft: '10px',
                          paddingRight: '10px',
                          paddingTop: '10px',
                          paddingBottom: '10px',
                          display: 'flex',
                          alignItems: 'center',
                          gap: '12px',
                          cursor: 'pointer',
                          '& .MuiPickersOutlinedInput-notchedOutline': {
                            border: 'none',
                          },
                          '&:hover .MuiPickersOutlinedInput-notchedOutline': {
                            border: 'none',
                          },
                          '&.Mui-focused .MuiPickersOutlinedInput-notchedOutline': {
                            border: 'none',
                          },
                          '&:hover': {
                            backgroundColor: '#f9fafb',
                          },
                        },
                        '& .MuiPickersSectionList-root': {
                          padding: 0,
                          gap: '2px',
                          fontSize: '14px',
                          '@media (min-width: 640px)': {
                            fontSize: '16px',
                          },
                          color: '#A4A4A4',
                        },
                        '& .MuiPickersInputBase-input': {
                          padding: '0 !important',
                          fontSize: '12px',
                          fontFamily: 'Outfit, sans-serif',
                          color: '#A4A4A4',
                          cursor: 'pointer',
                        },
                        '& .MuiInputAdornment-root.MuiInputAdornment-positionEnd': {
                          display: 'none',
                        },
                      },
                      InputProps: {
                        startAdornment: (
                          <CalendarIcon className="w-5 h-5  text-[#A4A4A4] shrink-0" style={{ marginRight: 0 }} />
                        ),
                        readOnly: true,
                      },
                    },
                    actionBar: {
                      actions: ['clear'],
                    },
                    popper: {
                      placement: 'bottom-start',
                      sx: {
                        '& .MuiPaper-root': {
                          borderRadius: '16px',
                          boxShadow: '0px 4px 20px rgba(0, 0, 0, 0.1)',
                          mt: 1,
                        },
                      },
                    },
                  }}
                  slots={{
                    openPickerIcon: () => null,
                  }}
                />
              </LocalizationProvider>
              <button
                onClick={() => setFilterDrawerOpen(true)}
                className="lg:hidden bg-white rounded-[45px] h-[41px] text-[#A4A4A4] flex items-center justify-center gap-[10px] px-[14px] py-[10px] flex-1 min-w-0"
              >
                <Filter className="w-5 h-5 text-[#A4A4A4]!" /> Filters
              </button>
             </div>
             
             {/* Filter Drawer for Mobile */}
             <Drawer
               anchor="right"
               open={filterDrawerOpen}
               onClose={() => setFilterDrawerOpen(false)}
               PaperProps={{
                 sx: {
                   width: { xs: '85%', sm: '400px' },
                   maxWidth: '400px',
                   padding: '20px',
                 },
               }}
             >
               <div className="flex items-center justify-between mb-6">
                 <h2 className="text-[#2E2E2E] font-bold text-[20px] font-outfit">Filters</h2>
                 <IconButton
                   onClick={() => setFilterDrawerOpen(false)}
                   sx={{
                     padding: '8px',
                   }}
                 >
                   <ClearIcon />
                 </IconButton>
               </div>
               <FiltersSidebar
                 filters={{
                   sortBy: state.sortBy,
                   quickFilters: state.quickFilters,
                   selectedRating: state.selectedRating,
                 }}
                 onFilterChange={handleFilterChange}
               />
             </Drawer>
            </div>
          </div>

          <div className="mb-8">
            {/* <h2 className="text-[#2E2E2E] font-bold text-[24px] font-outfit mb-[22px]">Services for You</h2> */}
            <ServiceCategories onCategoryClick={handleServiceClick} activeCategory={state.mainServiceId}/>
          </div>

          {isLoading || isFetching ? (
            <div className="flex justify-center py-10">
              <Loader size={48} color="#004C4C" />
            </div>
          ) : (
            <>
              {professionals.length > 0 && (
                <>
                  <div className="mb-8">
                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    {professionals.map(professional => (
                      <DashboardProfessionalCard key={professional.id || professional._id} professional={professional} onCardClick={() => navigate(`/client/professionals/${professional._id}`)} />
                    ))}
                    </div>
                  </div>
                  {filterData?.pagination && filterData.pagination.totalPages > 1 && (
                    <div className="flex justify-center mb-8">
                      <Stack direction="row" spacing={2}>
                      <Pagination
                        count={filterData.pagination.totalPages}
                        page={state.page || 1}
                        onChange={handlePageChange}
                        variant="outlined"
                        shape="rounded"
                        color="primary"
                        siblingCount={window.innerWidth < 640 ? 0 : 1}
                        boundaryCount={window.innerWidth < 640 ? 0 : 0}
                        sx={{
                          '& .MuiPaginationItem-root, & .MuiPaginationItem-ellipsis ': {
                            padding: '18px 18px',
                            cursor: 'pointer',
                            borderRadius: '8px',
                            margin: '0 4px',
                            border: '1px solid #E5E5E5',
                            '&.Mui-selected': {
                              backgroundColor: '#004D4D',
                              color: 'white',
                              border: '1px solid #004D4D',
                              '&:hover': {
                                backgroundColor: '#003333',
                              },
                            },
                            '&:hover': {
                              backgroundColor: '#f9fafb',
                            },
                          },
                          '& .MuiPaginationItem-ellipsis': {
                           padding: '9px 18px 9px 18px',
                          },
                        }}
                      />
                      </Stack>
                    </div>
                  )}
                </>
              )}

              {!isLoading && professionals.length === 0 && (
                <div className="text-center py-10 text-[#1C1C1C] font-outfit font-normal">
                  {professionals.length === 0 && state.searchQuery.trim()
                    ? 'No results found'
                    : 'No results found. Apply filters or start searching to see results'}
                </div>
              )}
            </>
          )}
        </div>
      </div>
    </div>
  );
}

