import { Request } from 'express';

export interface PaginationParams {
  page: number;
  limit: number;
  skip: number;
}

export interface PaginationMeta {
  total: number;
  page: number;
  limit: number;
  totalPages: number;
  hasNext: boolean;
  hasPrev: boolean;
}

export interface PaginatedResponse<T> {
  success: boolean;
  message: string;
  data: T[];
  pagination: PaginationMeta;
}

/**
 * Parse pagination parameters from request query
 * @param req Express Request object
 * @param defaultLimit Default limit if not provided (default: 10)
 * @returns Pagination parameters (page, limit, skip)
 */
export const getPaginationParams = (req: Request, defaultLimit: number = 10): PaginationParams => {
  const page = Math.max(1, parseInt(req.query.page as string) || 1);
  const limit = Math.max(1, parseInt(req.query.limit as string) || defaultLimit);
  const skip = (page - 1) * limit;

  return { page, limit, skip };
};

/**
 * Generate pagination metadata
 * @param total Total number of documents
 * @param page Current page number
 * @param limit Items per page
 * @returns Pagination metadata object
 */
export const getPaginationMeta = (total: number, page: number, limit: number): PaginationMeta => {
  const totalPages = Math.ceil(total / limit);
  
  return {
    total,
    page,
    limit,
    totalPages,
    hasNext: page < totalPages,
    hasPrev: page > 1
  };
};

/**
 * Create a standardized paginated response
 * @param data Array of data items
 * @param total Total count of items
 * @param page Current page number
 * @param limit Items per page
 * @param message Success message
 * @returns Standardized paginated response object
 */
export const createPaginatedResponse = <T>(
  data: T[],
  total: number,
  page: number,
  limit: number,
  message: string = 'Data fetched successfully'
): PaginatedResponse<T> => {
  return {
    success: true,
    message,
    data,
    pagination: getPaginationMeta(total, page, limit)
  };
};

/**
 * All-in-one helper: Extract params and create response
 * @param req Express Request object
 * @param data Array of data items
 * @param total Total count of items
 * @param message Success message
 * @param defaultLimit Default limit if not provided
 * @returns Complete paginated response with parsed params
 */
export const paginateResponse = <T>(
  req: Request,
  data: T[],
  total: number,
  message: string = 'Data fetched successfully',
  defaultLimit: number = 10
): PaginatedResponse<T> => {
  const { page, limit } = getPaginationParams(req, defaultLimit);
  return createPaginatedResponse(data, total, page, limit, message);
};

