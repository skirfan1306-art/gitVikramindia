<?php

if (!function_exists('uploadImage')) {

    /**
     * @param Request $request
     * @param string  $fieldName   (input name)
     * @param string|null $oldImage (full url from DB)
     * @param string $folder       (about / services / etc)
     * @return string|null         (full image url)
     */
    function uploadImage($request, $fieldName, $oldImage = null, $folder = 'about')
    {
        $basePath = 'assets/admin/images/' . $folder;

        if ($request->hasFile($fieldName)) {

            // Delete old image
            if ($oldImage) {
                $oldPath = public_path(
                    str_replace(url('/') . '/', '', $oldImage)
                );

                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // Create folder if not exists
            if (!file_exists(public_path($basePath))) {
                mkdir(public_path($basePath), 0777, true);
            }

            // Image name
            $imageName = time() . '_' . $fieldName . '.' . $request->$fieldName->extension();

            // Upload
            $request->$fieldName->move(public_path($basePath), $imageName);

            // Return FULL URL
            return url($basePath . '/' . $imageName);
        }

        return $oldImage;
    }
}
