import { useParams, useNavigate } from 'react-router-dom';
import { useGetBlogByIdQuery } from '../../../store/api/admin/blogApi';
import Loader from '../../../modules/atoms/loader';
import BackArrow from '../../../components/svgIcons/backArrow';
import Button from '../../../modules/atoms/button';
import { formatDate } from '../../../utils/dateUtils';
import { StatusBadge } from '../../../modules/molecules/tableCells';

export default function BlogDetail() {
  const { blogId } = useParams();
  const navigate = useNavigate();

  const { data: blogData, isLoading, isError } = useGetBlogByIdQuery(blogId, {
    skip: !blogId,
  });

  const blog = blogData?.data;

  if (isLoading) {
    return (
      <div className="flex items-center justify-center py-20">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }

  if (isError || !blog) {
    return (
      <div className="flex flex-col items-center justify-center py-20">
        <p className="text-lg text-gray-600 mb-4">Blog not found</p>
        <Button
          variant="secondary"
          size="sm"
          onClick={() => navigate('/admin/content-management')}
        >
          Back to Blogs
        </Button>
      </div>
    );
  }

  return (
    <div className="w-full min-h-screen bg-white py-6">
      <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {/* Header */}
        <div className="flex items-center justify-between gap-4">
          <div className="flex items-center gap-4">
            <button
              onClick={() => navigate(-1)}
              className="flex items-center gap-2 cursor-pointer"
            >
              <BackArrow className="w-6 h-6 rotate-270" />
              <span className="text-sm text-[#4A4A4A] hover:text-[#0A2E2E]">Back</span>
            </button>
            <div>
            </div>
          </div>
          <div className="flex items-center gap-3">
            <StatusBadge status={blog.status} />
            <Button
              variant="secondary"
              size="sm"
              className="rounded-lg min-w-[100px]!"
              onClick={() => navigate(`/admin/content-management/blog/edit/${blogId}`)}
            >
              Edit
            </Button>
          </div>
        </div>
        <h2 className="text-3xl md:text-4xl font-semibold text-[#0A2E2E] font-outfit">
            {blog.title}
          </h2>

        {blog.featureImage && (
          <div className="w-full rounded-[28px] overflow-hidden bg-[#E6EDED]">
            <img
              src={blog.featureImage}
              alt={blog.title}
              className="w-full h-[400px] object-cover"
              onError={(e) => {
                e.target.style.display = 'none';
              }}
            />
          </div>
        )}

        {/* Blog Content */}
        <div className="bg-white  space-y-6">
          <div
            className="blog-content"
            dangerouslySetInnerHTML={{ __html: blog.content }}
            style={{
              fontFamily: 'Outfit, sans-serif',
              color: '#1C1C1C',
              lineHeight: '1.6',
            }}
          />

          {blog.tags && Array.isArray(blog.tags) && blog.tags.length > 0 && (
            <div className="flex items-start gap-2 mt-6 pt-6  border-t border-gray-200 ">
              <span className="text-sm font-medium text-[#6F6F6F]">Tags:</span>
              <div className="flex flex-wrap gap-2">
                {blog.tags.map((tag, index) => (
                  <span
                    key={index}
                    className="rounded-full bg-[#E5EDED] px-3 sm:px-4 md:px-5 py-1.5 sm:py-2 text-xs sm:text-sm font-normal text-[#565A73]"
                  >
                    {tag}
                  </span>
                ))}
              </div>
            </div>
          )}

          <div className="flex flex-col justify-between sm:flex-row sm:items-center gap-4 sm:gap-6 pt-6 mt-6 border-t border-gray-200">
            <div className="flex items-center gap-3">
              <div className="flex flex-col">
                <span className="text-xs font-medium text-[#6F6F6F] uppercase tracking-wide">Author</span>
                <div className="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 mt-1">
                  <span className="text-sm font-semibold text-[#0A2E2E]">
                    {blog.author?.name || 'Unknown Author'}
                  </span>
                  {blog.author?.email && (
                    <>
                      <span className="hidden sm:inline text-[#6F6F6F]">•</span>
                      <span className="text-sm text-[#4A4A4A]">{blog.author.email}</span>
                    </>
                  )}
                </div>
              </div>
            </div>
            <div className="flex items-center gap-3">
              <div className="flex flex-col">
                <span className="text-xs font-medium text-[#6F6F6F] uppercase tracking-wide">Published</span>
                <span className="text-sm font-medium text-[#0A2E2E] mt-1">
                  {blog.publishedAt ? formatDate(blog.publishedAt) : (blog.createdAt ? formatDate(blog.createdAt) : 'Not published')}
                </span>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  );
}

