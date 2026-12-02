-- Optional server-generated relative path to a public doctor profile photo.
ALTER TABLE Doctor ADD COLUMN PhotoPath VARCHAR(100) NULL DEFAULT NULL;
