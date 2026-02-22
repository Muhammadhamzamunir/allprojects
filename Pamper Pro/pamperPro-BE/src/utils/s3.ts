import { S3Client, DeleteObjectCommand, CopyObjectCommand } from '@aws-sdk/client-s3';
import { Upload } from '@aws-sdk/lib-storage';

const s3Client = new S3Client({
  region: process.env.AWS_REGION,
  credentials: {
    accessKeyId: process.env.AWS_ACCESS_KEY_ID || '',
    secretAccessKey: process.env.AWS_SECRET_ACCESS_KEY || '',
  },
});

const BUCKET_NAME = process.env.AWS_S3_BUCKET || '';

export const uploadToS3 = async (
  file: Express.Multer.File,
  folder: string = 'uploads',
  userEmail?: string
): Promise<string> => {
  const timestamp = Date.now();
  const safeName = file.originalname.replace(/\s+/g, '-');
  const key = userEmail
    ? `${folder}/${userEmail}/${timestamp}-${safeName}`
    : `${folder}/${timestamp}-${safeName}`;

  const upload = new Upload({
    client: s3Client,
    params: {
      Bucket: BUCKET_NAME,
      Key: key,
      Body: file.buffer,
      ContentType: file.mimetype,
    },
  });

  await upload.done();

  // Return the S3 URL
  return `https://${BUCKET_NAME}.s3.${process.env.AWS_REGION || 'us-east-1'}.amazonaws.com/${key}`;
};

export const deleteFromS3 = async (fileUrl: string): Promise<void> => {
  // Extract key from URL
  const url = new URL(fileUrl);
  const key = url.pathname.substring(1); // Remove leading slash

  await s3Client.send(
    new DeleteObjectCommand({
      Bucket: BUCKET_NAME,
      Key: key,
    })
  );
};


export const moveFromTemporaryToPermanent = async (
  tempUrl: string,
  permanentFolder: string,
  userId?: string
): Promise<string> => {
  try {
    const tempUrlObj = new URL(tempUrl);
    const tempKey = tempUrlObj.pathname.substring(1);
    
    const filename = tempKey.split('/').pop() || `image-${Date.now()}.jpg`;
    const timestamp = Date.now();
    
    const permanentKey = userId
      ? `${permanentFolder}/${userId}/${timestamp}-${filename}`
      : `${permanentFolder}/${timestamp}-${filename}`;

    await s3Client.send(
      new CopyObjectCommand({
        Bucket: BUCKET_NAME,
        CopySource: `${BUCKET_NAME}/${tempKey}`,
        Key: permanentKey,
      })
    );

    await s3Client.send(
      new DeleteObjectCommand({
        Bucket: BUCKET_NAME,
        Key: tempKey,
      })
    );

    return `https://${BUCKET_NAME}.s3.${process.env.AWS_REGION || 'us-east-1'}.amazonaws.com/${permanentKey}`;
  } catch (error) {
    console.error('Error moving file from temporary to permanent:', error);
    throw error;
  }
};