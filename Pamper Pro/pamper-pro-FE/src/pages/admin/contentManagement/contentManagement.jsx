import React, { useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import MetricCard from '../../../modules/molecules/metricCard';
import Table from '../../../modules/molecules/table';
import { ActionMenu, CategoryCell, StatusBadge, DateCell } from '../../../modules/molecules/tableCells';
import { getColSpanClass } from '../../../utils/gridUtils';
import AddNewDropdown from '../../../components/admin/contentManagement/addNewDropdown';
import Loader from '../../../modules/atoms/loader';
import Modal from '../../../modules/atoms/modal';
import Button from '../../../modules/atoms/button';
import { useGetAnnouncementsCountQuery } from '../../../store/api/admin/announcementApi';
import { useGetMainServicesCountQuery } from '../../../store/api/admin/mainServiceApi';
import { useGetBlogsQuery, useDeleteBlogMutation, useGetBlogsCountQuery } from '../../../store/api/admin/blogApi';
import { toast } from 'sonner';

const COLUMN_TEMPLATE =
  'minmax(50px, 0.5fr) minmax(50px,0.6fr) minmax(200px,0.3fr) minmax(60px,0.2fr) minmax(60px,0.2fr) minmax(60px,0.1fr) 60px';

export default function ContentManagement() {
  const navigate = useNavigate();
  const { data: announcementsCount, isLoading: isLoadingAnnouncementsCount } = useGetAnnouncementsCountQuery();
  const { data: mainServicesCount, isLoading: isLoadingMainServicesCount } = useGetMainServicesCountQuery();
  const { data: blogsCount, isLoading: isLoadingBlogsCount } = useGetBlogsCountQuery();
  const { data: blogData, isLoading: isLoadingBlogs } = useGetBlogsQuery();
  const [deleteBlog, { isLoading: isDeleting }] = useDeleteBlogMutation();
  const blogArticles = blogData?.data || [];
  const [deleteConfirmModal, setDeleteConfirmModal] = useState({ open: false, blogId: null, blogTitle: '' });

  const pagination = useMemo(() => {
    return ()=> blogData?.data?.pagination;
  }, [blogData?.data?.pagination]);
  const dropdownItems = [
    {
      id: 'add-main-service',
      label: 'Main Service',
      onClick: () => navigate('/admin/content-management/main-service/add'),
    },
    {
      id: 'add-blog',
      label: 'Blog',
      onClick: () => navigate('/admin/content-management/blog/add'),
    }
  ];


  const handleDeleteClick = (row) => {
    setDeleteConfirmModal({
      open: true,
      blogId: row._id,
      blogTitle: row.title || 'this blog',
    });
  };

  const handleConfirmDelete = async () => {
    if (!deleteConfirmModal.blogId) return;
    
    try {
      await deleteBlog(deleteConfirmModal.blogId).unwrap();
      toast.success('Blog deleted successfully');
      setDeleteConfirmModal({ open: false, blogId: null, blogTitle: '' });
    } catch (error) {
      console.error('Error deleting blog:', error);
      toast.error(error?.data?.message || 'Failed to delete blog');
    }
  };

  const handleCancelDelete = () => {
    setDeleteConfirmModal({ open: false, blogId: null, blogTitle: '' });
  };


  const extractTextFromHTML = (html, maxLength = 150) => {
    if (!html) return '';
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = html;

    let text = tempDiv.textContent || tempDiv.innerText || '';
    text = text.replace(/\s+/g, ' ').trim();
    if (text.length > maxLength) {
      text = text.substring(0, maxLength) + '...';
    }
    
    return text;
  };

  const BLOG_COLUMNS = [
    {
      id: 'title',
      label: 'TITLE',
      key: 'title',
      render: row => <span className="text-sm font-medium text-[#0A2E2E]">{row.title}</span>,
    },
    {
      id: 'tags',
      label: 'TAGS',
      key: 'tags',
      render: row => <CategoryCell categories={row.tags} />,
    },
    {
      id: 'content',
      label: 'CONTENT',
      key: 'content',
      render: row => (
        <p className="text-sm text-[#4A4A4A] line-clamp-2 max-w-[250px]">
          {extractTextFromHTML(row.content)}
        </p>
      ),
    },
    {
      id: 'creationDate',
      label: 'CREATION DATE',
      key: 'creationDate',
      render: row => <DateCell date={row.createdAt} />,
    },
    {
      id: 'author',
      label: 'AUTHOR',
      key: 'author',
      render: row => <span className="text-sm text-[#4A4A4A]">{row?.author?.name || ''}</span>,
    },
    {
      id: 'status',
      label: 'STATUS',
      key: 'status',
      render: row => <StatusBadge status={row.status} />,
    },
    {
      id: 'actions',
      label: '',
      key: 'actions',
      render: row => (
        <div onClick={e => e.stopPropagation()}>
          <ActionMenu
            actions={[
              {
                id: 'edit',
                label: 'Edit',
                onClick: () => navigate(`/admin/content-management/blog/edit/${row._id}`),
              },
              {
                id: 'delete',
                label: 'Delete',
                tone: 'danger',
                onClick: () => handleDeleteClick(row),
              },
            ]}
          />
        </div>
      ),
      className: 'justify-end',
    },
  ];

  if (isLoadingAnnouncementsCount || isLoadingMainServicesCount || isLoadingBlogs) {
    return (
      <div className="flex items-center justify-center py-10">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }
  return (
    <div className="space-y-6 w-full max-w-full min-w-0">
      <div className="flex items-start justify-between gap-4 min-w-0">
        <div className="grid grid-cols-12 gap-4 lg:gap-6 flex-1 min-w-0">
          <MetricCard
            title="Total Blogs"
            value={String(blogsCount?.data || 0)}
            variant="primary"
            className={getColSpanClass(5)}
            iconClassName="hidden"
          />
          <MetricCard
            title="Total Main Services"
            value={String(mainServicesCount?.data || 0)}
            variant="light"
            className={getColSpanClass(4)}
            iconClassName="hidden"
            onClick={() => navigate('/admin/content-management/main-service')}
          />
          <div className={`${getColSpanClass(3)} md:col-span-full flex flex-col  gap-6`}>
            <MetricCard
              title="Announcements"
              value={String(announcementsCount?.data || 0)}
              variant="light"
              className="min-h-auto! w-full!"
              iconClassName="hidden"
              onClick={() => navigate('/admin/content-management/promotion-message')}
            />
            <AddNewDropdown dropdownItems={dropdownItems} />
          </div>
        </div>
      </div>

      <Table
        title="Blogs Articles"
        columns={BLOG_COLUMNS}
        data={blogArticles}
        columnTemplate={COLUMN_TEMPLATE}
        isLoading={isLoadingBlogs}
        pagination={pagination}
        onRowClick={row => navigate(`/admin/content-management/blog/${row._id}`)}
      />

      {/* Delete Confirmation Modal */}
      <Modal
        open={deleteConfirmModal.open}
        onClose={handleCancelDelete}
        title="Delete Blog"
        description={`Are you sure you want to delete "${deleteConfirmModal.blogTitle}"? This action cannot be undone.`}
        maxWidth="600px"
      >
        <div className="flex flex-col gap-4 pt-4">
          <div className="flex items-center justify-end gap-3">
            <Button
              variant="light"
              size="sm"
              onClick={handleCancelDelete}
              disabled={isDeleting}
            >
              Cancel
            </Button>
            <Button
              variant="secondary"
              size="sm"
              onClick={handleConfirmDelete}
              disabled={isDeleting}
            >
              {isDeleting ? <Loader size={18} color="#ffffff" /> : 'Delete'}
            </Button>
          </div>
        </div>
      </Modal>
    </div>
  );
}
