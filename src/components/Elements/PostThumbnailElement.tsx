import React, { useEffect, useState, useRef } from "react";
import apiFetch from "@wordpress/api-fetch";
import { Spinner } from "@wordpress/components";

interface PropsI {
  media_id: number;
  alt?: string;
  style?: React.CSSProperties;
  className?: string;
}

const PostThumbnailElement = ({ media_id, alt = "", style = {}, className = "image-cover" }: PropsI) => {
  const [imgSrc, setImgSrc] = useState<string | null>(null);
  const [loading, setLoading] = useState<boolean>(false);
  const [isInView, setIsInView] = useState<boolean>(false);
  const [hasFetched, setHasFetched] = useState<boolean>(false); // New state variable
  const imageRef = useRef<HTMLImageElement | HTMLDivElement | null>(null);
  // Set up the IntersectionObserver
  useEffect(() => {
    const observer = new IntersectionObserver(
      ([entry]) => {
        if (entry.isIntersecting) {
          setIsInView(true);
          observer.disconnect();
        }
      },
      {
        rootMargin: "0px",
        threshold: 0.1,
      },
    );

    if (imageRef.current) {
      observer.observe(imageRef.current);
    }
    return () => {
      if (imageRef.current) {
        observer.unobserve(imageRef.current);
      }
    };
  }, []);

  // Fetch image data only when in view and not already fetched
  useEffect(() => {
    if (!isInView || hasFetched) {
      return;
    }

    let image_id = media_id;
    if (!media_id) {
      image_id = +wpApiSettings.post_placeholder_media_id;
    }

    setLoading(true);
    apiFetch({ path: `/wp/v2/media/${image_id}` })
      .then((media: any) => {
        setImgSrc(media?.source_url || null);
        setHasFetched(true); // Set the flag to true after a successful fetch
      })
      .catch((err) => {
        console.error("Error fetching media:", err);
        setImgSrc(null);
        setHasFetched(true); // Also set the flag on error to prevent retries
      })
      .finally(() => {
        setLoading(false);
      });
  }, [media_id, isInView, hasFetched]);

  if (!isInView || loading) {
    return (
      <div className="grid w-full h-full place-center " style={style} ref={imageRef}>
        <Spinner fontSize={50} style={{ marginInline: "auto", width: "1.5rem", height: "1.5rem" }} />
      </div>
    );
  }

  if (!imgSrc) {
    return null;
  }

  return <img src={imgSrc} alt={alt} style={style} className={className} ref={imageRef as React.RefObject<HTMLImageElement>} />;
};

export default PostThumbnailElement;
