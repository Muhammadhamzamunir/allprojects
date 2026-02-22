import { useNavigate, useParams } from 'react-router-dom';
import { useForm, Controller } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import { addBlogSchema } from '../../../validations/admin/addBlogValidation';
import { useCreateBlogMutation, useUpdateBlogMutation, useGetBlogByIdQuery, useUploadImageMutation } from '../../../store/api/admin/blogApi';
import Loader from '../../../modules/atoms/loader';
import BackArrow from '../../../components/svgIcons/backArrow';
import Button from '../../../modules/atoms/button';
import Input from '../../../modules/atoms/input';
import Textarea from '../../../modules/atoms/textarea';
import Select from '../../../modules/atoms/select';
import { toast } from 'sonner';
import { useRef, useState, useEffect } from 'react';
import { Editor } from '@tinymce/tinymce-react';
import tinymce from 'tinymce/tinymce';
import 'tinymce/themes/silver';
import 'tinymce/icons/default';
import 'tinymce/models/dom';
import 'tinymce/skins/ui/oxide/skin.min.css';
import 'tinymce/skins/ui/oxide/content.min.css';
import 'tinymce/plugins/anchor';
import 'tinymce/plugins/advlist';
import 'tinymce/plugins/autolink';
import 'tinymce/plugins/charmap';
import 'tinymce/plugins/code';
import 'tinymce/plugins/codesample';
import 'tinymce/plugins/fullscreen';
import 'tinymce/plugins/insertdatetime';
import 'tinymce/plugins/image';
import 'tinymce/plugins/link';
import 'tinymce/plugins/lists';
import 'tinymce/plugins/searchreplace';
import 'tinymce/plugins/table';
import 'tinymce/plugins/visualblocks';
import 'tinymce/plugins/wordcount';


export default function BlogForm({ mode = 'create' }) {
    const navigate = useNavigate();
    const { blogId } = useParams();
    const isEditMode = mode === 'edit' || !!blogId;
    const actualBlogId = blogId;
    const [createBlog, { isLoading: isCreating }] = useCreateBlogMutation();
    const [updateBlog, { isLoading: isUpdating }] = useUpdateBlogMutation();
    const [uploadImage] = useUploadImageMutation();
    const { data: blogData, isLoading: isLoadingBlog } = useGetBlogByIdQuery(actualBlogId, { skip: !isEditMode || !actualBlogId });
    const featureImageInputRef = useRef(null);
    const editorRef = useRef(null);
    const [featureImage, setFeatureImage] = useState(null);
    const [featureImagePreview, setFeatureImagePreview] = useState(null);
    const [editorContent, setEditorContent] = useState('');
    const [isUploadingEditorImage, setIsUploadingEditorImage] = useState(false);
    const { register, handleSubmit, setValue, watch, reset, control, formState: { errors } } = useForm({
        resolver: yupResolver(addBlogSchema),
        defaultValues: {
            id: '',
            title: '',
            tags: '',
            content: '',
            featureImage: '',
            status: 'draft',
        },
    });

    useEffect(() => {
        if (isEditMode && blogData?.data) {
            const blog = blogData.data;
            reset({
                id: blog._id || '',
                title: blog.title || '',
                tags: Array.isArray(blog.tags) ? blog.tags.join(', ') : (blog.tags || ''),
                content: blog.content || '',
                featureImage: blog.featureImage || '',
                status: blog.status || 'draft',
            });
            setEditorContent(blog.content || '');
            if (blog.featureImage) {
                setFeatureImagePreview(blog.featureImage);
            }
        }
    }, [blogData, isEditMode, reset]);

    const handleClose = () => {
        navigate('/admin/content-management');
    };

    const onSubmit = async (data) => {
        try {
            const content = editorRef.current?.getContent() || editorContent || data.content;
            const formData = new FormData();
            formData.append('id', data.id);
            formData.append('title', data.title);
            formData.append('tags', data.tags || '');
            formData.append('content', content);
            formData.append('status', data.status || 'draft');
            
            if (data.featureImage instanceof File) {
                formData.append('featureImage', data.featureImage);
            } else if (featureImage instanceof File) {
                formData.append('featureImage', featureImage);
            } else {
                formData.append('featureImage', data.featureImage || '');
            }
            if (isEditMode && actualBlogId) {
                await updateBlog({ id: actualBlogId, ...Object.fromEntries(formData.entries()) }).unwrap();
            } else {
                await createBlog(formData).unwrap();
            }
            navigate('/admin/content-management');
        } catch (error) {
            console.error('Error submitting blog form:', error);
            toast.error(error?.data?.message || 'Error submitting blog form');
        }
    };
    const handleFeatureImageChange = (e) => {
        const file = e.target.files?.[0];
        if (!file) {
            setFeatureImage(null);
            setFeatureImagePreview(null);
            setValue('featureImage', '', { shouldValidate: true });
            return;
        }
        setFeatureImage(file);
        setFeatureImagePreview(URL.createObjectURL(file));
        setValue('featureImage', file, { shouldValidate: true });
    };

    const imageFilePicker = async (callback, value, meta) => {
        const input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');
        input.onchange = async (e) => {
            const file = e.target.files[0];
            if (file) {
                setIsUploadingEditorImage(true);
                try {
                    const formData = new FormData();
                    formData.append('image', file);
                    
                    const response = await uploadImage(formData).unwrap();
                    const imageUrl = response?.data?.imageUrl || response?.imageUrl;
                    
                    if (imageUrl) {
                        callback(imageUrl, {
                            alt: file.name
                        });
                        toast.success('Image uploaded successfully');
                    } else {
                        toast.error('Failed to get image URL from server');
                    }
                } catch (error) {
                    console.error('Error uploading image:', error);
                    toast.error(error?.data?.message || 'Failed to upload image');
                } finally {
                    setIsUploadingEditorImage(false);
                }
            }
        };
        input.click();
    };

    if (isEditMode && isLoadingBlog) {
        return (
            <div className="flex items-center justify-center py-20">
                <Loader size={48} color="#004C4C" />
            </div>
        );
    }

    return (
        <div className="w-full max-w-full min-w-0">
            <form onSubmit={handleSubmit(onSubmit)}>
                <div className="flex flex-col md:flex-row items-start justify-between gap-3 mb-6">
                    <div className="flex items-center">
                        <button onClick={() => navigate(-1)} className="flex items-center gap-2 cursor-pointer">
                            <BackArrow className="w-6 h-6 rotate-270" />
                        </button>
                        <h2 className="md:text-[28px] text-[26px] font-medium text-black font-outfit lg:px-6">
                            {isEditMode ? 'Edit Blog' : 'Add Blog'}
                        </h2>
                    </div>

                    <div className="flex items-end justify-end md:justify-start gap-2">
                        {isEditMode && (
                            <Controller
                                name="status"
                                control={control}
                                defaultValue="draft"
                                render={({ field }) => (
                                    <Select
                                        value={field.value || 'draft'}
                                        onChange={field.onChange}
                                        options={[
                                            { label: 'Draft', value: 'draft' },
                                            { label: 'Published', value: 'published' },
                                            { label: 'Archived', value: 'archived' },
                                        ]}
                                        variant="filled"
                                        size="lg"
                                        error={!!errors.status}
                                        className="w-[140px]! bg-transparent! ring-1! ring-[#004D4D]! text-black! hover:bg-[#004D4D]/10! hover:text-black! py-1.5!"
                                        errorMessage={errors.status?.message}
                                    />
                                )}
                            />
                        )}
                        <Button
                            variant="light"
                            className="rounded-lg!"
                            size="sm"
                            onClick={handleClose}
                        >
                            Cancel
                        </Button>
                        <Button
                            variant="secondary"
                            className="rounded-lg min-w-[150px]! whitespace-nowrap"
                            size="sm"
                            disabled={isCreating || isUpdating}
                            type="submit"
                        >
                            {(isCreating || isUpdating) ? <Loader size={18} color="#ffffff" /> : isEditMode ? 'Update Blog' : 'Save Blog'}
                        </Button>
                    </div>
                </div>


                <div className="flex flex-col lg:flex-row gap-6 items-start">
                    {/* Left - Form Fields */}
                    <div className="bg-[#E6EDED] rounded-[28px] p-6 flex-1 space-y-6">
                        <Input
                            label="Title"
                            placeholder="Enter title"
                            variant="filled"
                            size="lg"
                            {...register('title')}
                            error={!!errors.title}
                            errorMessage={errors.title?.message}
                        />

                        <Input
                            label="Tags"
                            placeholder="Enter tags (comma separated, e.g., health, wellness, beauty)"
                            variant="filled"
                            size="lg"
                            {...register('tags')}
                            error={!!errors.tags}
                            errorMessage={errors.tags?.message}
                        />

                        <div className="relative">
                            <label className="block text-sm font-medium text-gray-700 mb-2">
                                Content
                            </label>
                            
                            <div className="bg-white rounded-xl border border-gray-200 overflow-hidden relative">
                                {isUploadingEditorImage && (
                                    <div className="absolute inset-0 bg-black bg-opacity-30 flex items-center justify-center z-9999 rounded-xl">
                                        <div className="bg-white rounded-lg p-4 flex flex-col items-center gap-2">
                                            <Loader size={32} color="#004C4C" />
                                            <span className="text-sm text-gray-700">Uploading image...</span>
                                        </div>
                                    </div>
                                )}
                                <Editor
                                    value={editorContent}
                                    onInit={(evt, editor) => {
                                        editorRef.current = editor;
                                    }}
                                    init={{
                                        setup: (editor) => {
                                            editorRef.current = editor;
                                            editor.on('Change Input Undo Redo', () => {
                                                const content = editor.getContent();
                                                setEditorContent(content);
                                                setValue('content', content, { shouldValidate: true });
                                            });
                                        },
                                        skin: false,
                                        height: '9.20in',
                                        content_css: false,
                                        branding: false,
                                        promotion: false,
                                        toolbar_mode: 'sliding',
                                        plugins: [
                                            'anchor', 'advlist', 'autolink', 'charmap', 'code', 'codesample', 'fullscreen',
                                            'insertdatetime', 'link', 'lists', 'searchreplace',
                                            'table', 'visualblocks', 'wordcount'
                                        ],
                                        resize: false,
                                        toolbar: 'undo redo | styles | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
                                        tinycomments_mode: 'embedded',
                                        tinycomments_author: 'Pamper Pro',
                                        file_picker_callback: imageFilePicker,
                                        license_key: 'gpl',
                                    }}
                                />
                            </div>
                            {errors.content && (
                                <p className="text-red-500 text-sm mb-2">{errors.content.message}</p>
                            )}
                        </div>
                    </div>

                    {/* Right - Feature Icon */}
                    <div className="bg-[#E6EDED] rounded-[28px] p-6 w-full lg:w-80 space-y-4 self-start">
                        <div className="text-[22px] font-medium text-[#000000]">Feature Image</div>
                        <div
                            className={`h-44 rounded-xl bg-[#D9D9D9] flex flex-col items-center justify-center text-[#6F6F6F] text-sm p-2 cursor-pointer overflow-hidden ${
                                errors.featureImage ? 'border-2 border-red-500' : ''
                            }`}
                            onClick={() => featureImageInputRef.current?.click()}
                        >
                            {featureImagePreview ? (
                                <img
                                    src={featureImagePreview}
                                    alt="Feature Image"
                                    className="h-full w-full object-contain rounded-xl"
                                />
                            ) : (
                                <span></span>
                            )}
                            <input
                                ref={featureImageInputRef}
                                type="file"
                                accept="image/*"
                                className="hidden"
                                onChange={handleFeatureImageChange}
                            />
                        </div>
                        {errors.featureImage && (
                            <p className="text-red-500 text-sm mt-1">{errors.featureImage.message}</p>
                        )}
                        <Button
                            type="button"
                            variant="outline"
                            size="xl"
                            className="border-dashed w-full border-2! rounded-lg! text-[#004C4C]!"
                            onClick={() => featureImageInputRef.current?.click()}
                        >
                            {isEditMode && featureImagePreview && !featureImage ? 'Change Feature Image' : 'Add Feature Image'}
                        </Button>
                    </div>
                </div>
            </form>
        </div>
    );
}