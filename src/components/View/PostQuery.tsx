import React, { CSSProperties, useEffect, useState } from "react";
import { getHeaders } from "../../helpers/http";
import { useSelect } from "@wordpress/data";
import MediaElement from "../Elements/MediaElement";
import PostThumbnailElement from "../Elements/PostThumbnailElement";
import { preventDefault } from "../../helpers/prevent";

// Define the Props interface with a generic key K
interface PropsI<T, K extends keyof T> {
  attributes: T;
  setAttributes: (attributes: T) => void;
  AttributesKey: K; // The key to access the advert place ID
}
interface QueryI {
  orderBy: "title" | "date" | "id" | "rand";
  order: "asc" | "desc";
  selectedCategories: number[];
  numberOfItems: number;
}

const PostQueryView = <T extends Record<K, QueryI>, K extends keyof T>({ attributes, setAttributes, AttributesKey }: PropsI<T, K>) => {
  const { postsList, isResolvingPosts } = useSelect(
    (select: any) => {
      const { getEntityRecords, isResolving } = select("core");
      const postQuery = attributes[AttributesKey];

      const query: { [key: string]: any } = {
        per_page: postQuery.numberOfItems,
        orderby: postQuery.orderBy,
        categories: postQuery.selectedCategories.length > 0 ? postQuery.selectedCategories : undefined,
      };
      if (postQuery.orderBy !== "rand") {
        query.order = postQuery.order;
      }

      const postListPrep: PostI[] = getEntityRecords("postType", "post", query) || [];
      return {
        postsList: postListPrep,
        isResolvingPosts: isResolving("getEntityRecords", ["postType", "post", query]),
      };
    },
    [attributes[AttributesKey]],
  );

  const RenderCards = () => {
    // Helper function to get the featured image URL

    const cards = postsList.map((post: PostI, index: number) => {
      const cardContent = (
        <React.Fragment>
          <div className="card-figure">
            <PostThumbnailElement media_id={post.featured_media} className="image-cover" />
          </div>
          <div className="card-content">{post.title.rendered}</div>
        </React.Fragment>
      );

      if (index === 0) {
        return (
          <div key={post.id} title={post.title.rendered} className="card card-lg shadow">
            {cardContent}
          </div>
        );
      } else if (index === 1 || index === 2) {
        return (
          <div key={post.id} title={post.title.rendered} className="card card-sm shadow">
            {cardContent}
          </div>
        );
      } else {
        return (
          <div key={post.id} title={post.title.rendered} className="card card-md shadow">
            {cardContent}
          </div>
        );
      }
    });

    // Splice the array to group the small cards in a div
    const largeCard = cards[0];
    const smallCards = cards.slice(1, 3);
    const mediumCards = cards.slice(3);

    return (
      <React.Fragment>
        {largeCard}
        {smallCards.length > 0 && <div className="right-column-container">{smallCards}</div>}
        {mediumCards}
      </React.Fragment>
    );
  };
  if (isResolvingPosts) {
    return <div>Loading...</div>;
  }
  return (
    <div className="grid-span-2 posts-grid  grid grid-2 gap-3" style={styles}>
      {postsList.map((post: PostI, index: number) => {
        const cardContent = (
          <React.Fragment>
            <div className="card-figure">
              <PostThumbnailElement media_id={post.featured_media} className="image-cover" />
            </div>
            <div className="card-content">
              <h3 className="lines text-md" dangerouslySetInnerHTML={{ __html: post.title.rendered }}></h3>
            </div>
          </React.Fragment>
        );

        if (index === 0) {
          return (
            <a key={post.id} title={post.title.rendered} href={post.link} onClick={preventDefault} className="card card-lg shadow">
              {cardContent}
            </a>
          );
        } else if (index === 1 || index === 2) {
          return (
            <a key={post.id} title={post.title.rendered} href={post.link} onClick={preventDefault} className="card card-sm shadow">
              {cardContent}
            </a>
          );
        } else {
          return (
            <a key={post.id} title={post.title.rendered} href={post.link} onClick={preventDefault} className="card card-md shadow">
              {cardContent}
            </a>
          );
        }
      })}
    </div>
  );
};

export default PostQueryView;

const styles: CSSProperties = {};
interface PostI {
  id: number;
  link: string;
  title: { rendered: string };
  featured_media: number;
}
